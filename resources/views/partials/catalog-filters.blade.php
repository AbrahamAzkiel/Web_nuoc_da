<form class="catalog-filters" method="get" action="{{ $action }}">
    <label>
        Tìm sản phẩm
        <input type="search" name="search" value="{{ request('search') }}" maxlength="100">
    </label>
    <label>
        Giá từ
        <input type="number" name="min_price" min="0" max="9999999999" step="0.01" value="{{ request('min_price') }}">
    </label>
    <label>
        Đến
        <input type="number" name="max_price" min="0" max="9999999999" step="0.01" value="{{ request('max_price') }}">
    </label>
    <label>
        Sắp xếp
        <select name="sort">
            <option value="">Mặc định</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá tăng dần</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá giảm dần</option>
            <option value="newest" @selected(request('sort') === 'newest')>Mới nhất</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Cũ nhất</option>
        </select>
    </label>
    <button class="button button--primary" type="submit">Lọc sản phẩm</button>
</form>
