<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

/** Hỗ trợ sao chép tệp/thư mục dùng bởi các lệnh nhập dữ liệu cũ. */
class DirManager
{
    public function copyFiles(string $sourcePath, $destinationPath)
    {
        // Kiểm tra thư mục đích trước khi sao chép.
        if (!File::exists($destinationPath)) {
            // Tạo thư mục đích nếu chưa tồn tại.
            File::makeDirectory($destinationPath, $mode = 0755, true, true);
        }

        $files = File::files($sourcePath);

        foreach ($files as $file) {
            $filename = $file->getFilename();
            File::copy($sourcePath . '/' . $filename, $destinationPath . '/' . $filename);
        }

    }
}
