<?php

return [
    'title' => '設定',
    'server_info' => [
        'title' => '伺服器資訊',
        'information' => '詳細資訊',
        'name' => '伺服器名稱',
        'notification_name' => '伺服器名稱已更新',
        'description' => '描述',
        'notification_description' => '伺服器描述已更新',
        'failed' => '失敗',
        'uuid' => 'UUID',
        'id' => 'ID',

        'limits' => [
            'title' => '資源限制',
            'unlimited' => '無限制',
            'of' => '之',
            'cpu' => 'CPU',
            'memory' => '記憶體',
            'disk' => '磁碟空間',
            'backups' => '備份',
            'databases' => '資料庫',
            'allocations' => '分配',
            'no_allocations' => '此伺服器沒有分配',
        ],
    ],

    'node_info' => [
        'title' => '節點資訊',
        'name' => '節點名稱',
        'sftp' => [
            'title' => 'SFTP 詳細資訊',
            'connection' => '連線位址',
            'action' => '開啟 SFTP',
            'username' => '使用者名稱',
            'password' => '密碼',
            'password_body' => '您的 SFTP 密碼與您登入此面板的密碼相同。',
        ],
    ],

    'reinstall' => [
        'title' => '重新安裝伺服器',
        'body' => '重新安裝伺服器將會停止伺服器並重新執行安裝腳本。',
        'body2' => '某些檔案可能會被刪除或修改，建議您在繼續之前先備份您的資料！',
        'action' => '重新安裝伺服器',
        'modal' => '確認重新安裝伺服器？',
        'modal_description' => '您的伺服器將會停止並重新安裝，部分檔案可能會遺失。',
        'yes' => '是的，重新安裝伺服器',
        'notification_start' => '伺服器重新安裝已開始',
        'notification_fail' => '伺服器重新安裝失敗',
    ],
];
