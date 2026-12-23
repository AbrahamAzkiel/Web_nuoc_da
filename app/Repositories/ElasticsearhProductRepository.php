<?php

namespace App\Repositories;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Product;
use Elastic\Elasticsearch\Client;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

/** Tìm sản phẩm trong Elasticsearch, áp dụng bộ lọc và trả kết quả phân trang. */
class ElasticsearhProductRepository implements ProductRepository
{
    const INDEX = 'products';
    private Collection $filters;
    private array $prices;

    public function __construct(private Client $elasticsearch)
    {
    }

    public function availableSortFields(): Collection
    {
        return collect([
            'popularity' => 'created_at',
            'novelty' => 'created_at',
            'price' => 'price',
            'rating' => 'created_at',
        ]);
    }

    public function search(array $requestParams, int $perPage = 10): LengthAwarePaginator
    {
        $currentPage = Arr::get($requestParams, 'page', 1);
        $search = Arr::get($requestParams, 'search');
        $category = Arr::get($requestParams, 'category');
        $priceMinMax = Arr::get($requestParams, 'price');
        if ($priceMinMax) {
            $priceMinMax = str($priceMinMax)->explode('_')
                ->map(fn($v) => str($v)->toInteger());
        }

        $params = [
            'index' => self::INDEX,
            'body' => [
                'query' => [
                    'bool' => [
                        'must' => [],
                    ],
                ],
                'size' => $perPage,
                'from' => ($currentPage - 1) * $perPage,
                'sort' => [],
            ],
        ];

        // Sắp xếp kết quả theo trường và chiều đã chọn trên giao diện.
        if (Arr::get($requestParams, 'sort')) {
            [$field, $direction] = str(Arr::get($requestParams, 'sort'))->explode('_');
            if (in_array($direction, ['asc', 'desc']) && $this->availableSortFields()->has($field)) {
                $params['body']['sort'] = [
                    [
                        $this->availableSortFields()->get($field) => [
                            'order' => $direction,
                        ]
                    ]
                ];
            }
        }


        // Tìm kiếm theo tên hoặc mô tả sản phẩm.
        if ($search) {
            $params['body']['query']['bool']['must'][] = [
                'multi_match' => [
                    'query' => $search,
                    'fields' => ['name', 'description'],
                    'type' => 'most_fields',
                ],
            ];
        }

        // Giới hạn kết quả theo danh mục hiện tại.
        if ($category) {
            $params['body']['query']['bool']['must'][] = [
                'match' => [
                    'category' => $category,
                ],
            ];
        }

        // Lọc theo khoảng giá nếu người dùng đã chọn.
        if ($priceMinMax && $priceMinMax->count() === 2) {
            $params['body']['query']['bool']['filter']['range'] = [
                'price' => [
                    'gte' => $priceMinMax[0],
                    'lte' => $priceMinMax[1]
                ],
            ];
        }

        // Áp dụng các giá trị thuộc tính đã chọn trong bộ lọc.
        foreach (Arr::except($requestParams, ['page', 'search', 'category', 'price', 'sort']) as $field => $values) {
            if (empty($values)) {
                continue;
            }
            $values = array_filter(explode(',', $values));
            if (!count($values)) {
                continue;
            }

            $attributeConditions = [];

            foreach ($values as $value) {
                // string_facets là trường lồng nhau, lưu cặp mã thuộc tính và mã giá trị.
                $attributeConditions[] = [
                    'nested' => [
                        'path' => 'string_facets',
                        'query' => [
                            'bool' => [
                                'must' => [
                                    ['match' => ['string_facets.name' => $field]],
                                    ['match' => ['string_facets.value' => $value]],
                                ],
                            ],
                        ],
                    ],
                ];
            }

            // Tất cả nhóm bộ lọc phải khớp; trong mỗi nhóm, khớp một giá trị là đủ.
            $params['body']['query']['bool']['must'][] = ['bool' => ['should' => $attributeConditions]];
        }

        // Tính số lượng kết quả theo từng thuộc tính/giá trị để hiển thị bộ lọc.
        $params['body']['aggs'] = [
            'global_agg' => [
                'global' => new \stdClass(),
                'aggs' => [
                    'founded_products_aggs' => [
                        'filter' => $params['body']['query'],
                        'aggs' => [
                            'aggs_text_facets' => [
                                'nested' => [
                                    'path' => 'string_facets',
                                ],
                                'aggs' => [
                                    'name' => [
                                        'terms' => [
                                            'field' => 'string_facets.name',
                                            'size' => 1000
                                        ],
                                        'aggs' => [
                                            'value' => [
                                                'terms' => [
                                                    'field' => 'string_facets.value',
                                                    'size' => 1000
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        // Tính min/max trên toàn tập kết quả, không phụ thuộc khoảng giá đang chọn.
        $minMaxPriceFilter = $params['body']['query'];
        if (Arr::has($minMaxPriceFilter, 'bool.filter.range.price')) {
            Arr::forget($minMaxPriceFilter, 'bool.filter.range.price');
            if (!count(Arr::get($minMaxPriceFilter, 'bool.filter.range'))) {
                Arr::forget($minMaxPriceFilter, 'bool.filter.range');
            }
            if (!count(Arr::get($minMaxPriceFilter, 'bool.filter'))) {
                Arr::forget($minMaxPriceFilter, 'bool.filter');
            }
        }
        $params['body']['aggs']['global_agg']['aggs']['min_max_price'] = [
            'filter' => $minMaxPriceFilter,
            'aggs' => [
                'min_price' => [
                    'min' => [
                        'field' => 'price'
                    ]
                ],
                'max_price' => [
                    'max' => [
                        'field' => 'price'
                    ]
                ],
            ],
        ];

        $requestFilterAllValues = Attribute::whereIn('code', array_keys(Arr::except($requestParams, ['page', 'search', 'category', 'price', 'sort'])))
            ->with('values')
            ->get();

        // Tạo aggregation để vẫn hiển thị các giá trị lọc lân cận.
        foreach ($this->processFacetsWithNeighbors($requestParams, $requestFilterAllValues) as $filterName => $aggs) {
            $params['body']['aggs']['global_agg']['aggs'][$filterName] = $aggs;
        }

        $res = $this->elasticsearch->search($params);

        $this->processFacetsResult(Arr::get($res, 'aggregations.global_agg'), $requestFilterAllValues);

        $total = Arr::get($res, 'hits.total.value');
        $products = collect();

        if ($total > 0) {
            $idArray = Arr::pluck(Arr::get($res, 'hits.hits'), '_id');

            $products = Product::query()
                ->with(['media', 'attributeValues', 'attributeValues.attribute'])
                ->whereIn('id', $idArray)
                ->orderByRaw("FIELD(id, " . implode(",", $idArray) . ")")
                ->get();
        }

        return new LengthAwarePaginator(
            $products,
            $total,
            $perPage,
            $currentPage
        );
    }

    public function processFacetsWithNeighbors(array $requestParams, Collection $requestFilterAllValues): array
    {
        $search = Arr::get($requestParams, 'search');
        $category = Arr::get($requestParams, 'category');

        // Điều kiện tìm kiếm nền để tính các giá trị bộ lọc còn khả dụng.
        if ($search) {
            $startParams['bool']['must'][] = [
                'multi_match' => [
                    'query' => $search,
                    'fields' => ['name', 'description'],
                    'type' => 'most_fields',
                ],
            ];
        }

        // Giữ giới hạn danh mục khi tính các giá trị bộ lọc lân cận.
        if ($category) {
            $startParams['bool']['must'][] = [
                'match' => [
                    'category' => $category,
                ],
            ];
        }

        $requestSelectedFilters = collect(Arr::except($requestParams, ['page', 'search', 'category', 'price', 'sort']))
            ->filter(fn($values) => !empty($values))
            ->mapWithKeys(function ($values, $k) {
                $values = array_filter(explode(',', $values));
                return [$k => $values];
            })
            ->filter(fn($values) => !empty($values))->toArray();
        if (!count($requestSelectedFilters)) {
            return [];
        }

        $neighborParams = [];
        foreach ($requestFilterAllValues as $outerFilter) {
            if ($outerFilter->values->isEmpty()) {
                continue;
            }
            $neighborParams[$outerFilter->code]['filter'] = $startParams;
            foreach ($requestSelectedFilters as $filter => $values) {
                // Với bộ lọc đang tính, thay lựa chọn hiện tại bằng mọi giá trị cùng thuộc tính.
                if ($filter === $outerFilter->code) {
                    $values = $outerFilter->values->pluck('code')->toArray();
                }
                $attributeConditions = [];
                foreach ($values as $value) {
                    $attributeConditions[] = [
                        'nested' => [
                            'path' => 'string_facets',
                            'query' => [
                                'bool' => [
                                    'must' => [
                                        ['match' => ['string_facets.name' => $filter]],
                                        ['match' => ['string_facets.value' => $value]],
                                    ],
                                ],
                            ],
                        ],
                    ];


                }
                $neighborParams[$outerFilter->code]['filter']['bool']['must'][] = ['bool' => ['should' => $attributeConditions]];
            }

            $neighborParams[$outerFilter->code]['aggs'] = [
                'aggs_text_facets' => [
                    'nested' => [
                        'path' => 'string_facets',
                    ],
                    'aggs' => [
                        'filtered_name' => [
                            'filter' => [
                                'term' => [
                                    'string_facets.name' => $outerFilter->code,
                                ]
                            ],
                            'aggs' => [
                                'name' => [
                                    'terms' => [
                                        'field' => 'string_facets.name',
                                        'size' => 1000
                                    ],
                                    'aggs' => [
                                        'value' => [
                                            'terms' => [
                                                'field' => 'string_facets.value',
                                                'size' => 1000
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
        }
        return $neighborParams;
    }

    public function processFacetsResult(array $facets, Collection $requestFilterAllValues): void
    {
        // Chuyển kết quả aggregation thành bộ lọc và số lượng sản phẩm cho giao diện.
        $foundedProductsAggs = collect(Arr::get($facets, 'founded_products_aggs.aggs_text_facets.name.buckets'));
        $this->filters = Attribute::query()
            ->whereIn('code', $foundedProductsAggs->pluck('key')->toArray())
            ->with(['values' => function ($q) use ($foundedProductsAggs) {
                $q->whereIn('code', $foundedProductsAggs->pluck('value.buckets')->collapse()->pluck('key')->toArray())->orderBy('code');
            }])
            ->orderBy('code')
            ->get()
            ->map(function (Attribute $attribute) use ($foundedProductsAggs) {
                return [
                    'attribute' => $attribute,
                    'facet_count' => $foundedProductsAggs->where('key', $attribute->code)->first()['doc_count'],
                    'values' => $attribute->values->map(function (AttributeValue $value) use ($foundedProductsAggs, $attribute) {
                        return [
                            'value' => $value,
                            'facet_count' => collect($foundedProductsAggs->where('key', $attribute->code)->first()['value']['buckets'])
                                ->where('key', $value->code)->first()['doc_count'],
                        ];
                    }),
                ];
            });

        // Lấy giới hạn giá nhỏ nhất/lớn nhất từ aggregation.
        $this->prices['max_price'] = str(Arr::get($facets, 'min_max_price.max_price.value'))->toInteger();
        $this->prices['min_price'] = str(Arr::get($facets, 'min_max_price.min_price.value'))->toInteger();

        // Bổ sung các giá trị lân cận bị loại khỏi truy vấn lọc hiện tại.
        Arr::forget($facets, ['meta', 'doc_count', 'founded_products_aggs', 'min_max_price']);
        foreach ($facets as $filerName => $res) {
            $resFacets = collect(Arr::get(collect(Arr::get($res, 'aggs_text_facets.filtered_name.name.buckets'))
                ->where('key', $filerName)
                ->first(), 'value.buckets'))
                ->map(function ($v) use ($requestFilterAllValues, $filerName) {
                    return [
                        'value' => $requestFilterAllValues
                            ->where('code', $filerName)
                            ->first()->values->where('code', $v['key'])->first(),
                        'facet_count' => $v['doc_count'],
                    ];
                })->keyBy('value.code');
            $curKeys = $this->filters->where('attribute.code', $filerName)->first()['values']->keys();
            $this->filters->where('attribute.code', $filerName)->first()['values']->forget($curKeys->toArray())->push(...$resFacets->values());
        }
    }

    public function getFilters(): Collection
    {
        return $this->filters;
    }

    public function getPrices(): array
    {
        return $this->prices;
    }
}
