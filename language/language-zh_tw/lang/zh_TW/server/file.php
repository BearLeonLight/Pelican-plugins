<?php

return [
    'title' => '檔案管理',
    'name' => '名稱',
    'size' => '大小',
    'modified_at' => '修改時間',
    'actions' => [
        'open' => '開啟',
        'download' => '下載',
        'copy' => [
            'title' => '複製',
            'notification' => '檔案已複製',
        ],
        'upload' => [
            'title' => '上傳',
            'from_files' => '從檔案上傳',
            'from_url' => '從 URL 上傳',
            'url' => 'URL',
        ],
        'rename' => [
            'title' => '重新命名',
            'file_name' => '新檔案名稱',
            'notification' => '檔案已重新命名',
        ],
        'move' => [
            'title' => '移動',
            'directory' => '目錄',
            'directory_hint' => '輸入目的目錄路徑 (相對路徑)',
            'new_location' => '新位置',
            'new_location_hint' => '輸入新位置路徑 (相對路徑)',
            'notification' => '檔案已移動',
            'bulk_notification' => '已將 :count 個檔案移動至 :directory',
        ],
        'permissions' => [
            'title' => '權限',
            'read' => '讀取',
            'write' => '寫入',
            'execute' => '執行',
            'owner' => '擁有者',
            'group' => '群組',
            'public' => '其他人',
            'notification' => '權限已更改為 :mode',
        ],
        'archive' => [
            'title' => '壓縮',
            'archive_name' => '壓縮檔名稱',
            'notification' => '檔案已壓縮',
        ],
        'unarchive' => [
            'title' => '解壓縮',
            'notification' => '檔案已解壓縮',
        ],
        'new_file' => [
            'title' => '建立新檔案',
            'file_name' => '檔案名稱',
            'syntax' => '語法高亮',
            'create' => '建立',
        ],
        'new_folder' => [
            'title' => '建立新資料夾',
            'folder_name' => '資料夾名稱',
        ],
        'global_search' => [
            'title' => '全域搜尋',
            'search_term' => '搜尋字串',
            'search_term_placeholder' => '輸入搜尋字串，例如 *.txt',
            'search' => '搜尋',
        ],
        'delete' => [
            'notification' => '檔案已刪除',
            'bulk_notification' => '已刪除 :count 個檔案',
        ],
        'edit' => [
            'title' => '正在編輯：:file',
            'save_close' => '儲存並關閉',
            'save' => '儲存',
            'cancel' => '取消',
            'notification' => '檔案已儲存',
        ],
    ],
];
