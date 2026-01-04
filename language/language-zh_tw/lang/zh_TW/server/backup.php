<?php

return [
    'title' => '備份',
    'empty' => '沒有備份',
    'size' => '大小',
    'created_at' => '建立時間',
    'status' => '狀態',
    'is_locked' => '已鎖定',
    'backup_status' => [
        'in_progress' => '進行中',
        'successful' => '成功',
        'failed' => '失敗',
    ],
    'actions' => [
        'create' => [
            'title' => '建立備份',
            'limit' => '備份數量已達上限',
            'created' => ':name 已建立',
            'notification_success' => '備份建立成功',
            'notification_fail' => '備份建立失敗',
            'name' => '備份名稱',
            'ignored' => '忽略的檔案與目錄',
            'locked' => '鎖定？',
            'lock_helper' => '防止備份被自動或意外刪除，直到您手動解鎖。',
        ],
        'lock' => [
            'lock' => '鎖定',
            'unlock' => '解鎖',
        ],
        'download' => '下載',
        'restore' => [
            'title' => '還原備份',
            'helper' => '您的伺服器將會停止。在還原完成之前，將無法控制伺服器、存取檔案管理器或建立新備份。',
            'delete_all' => '在還原前刪除所有檔案？',
            'notification_started' => '還原程序已開始',
            'notification_success' => '備份還原成功',
            'notification_fail' => '備份還原失敗',
            'notification_fail_body_1' => '此伺服器目前無法執行還原操作。',
            'notification_fail_body_2' => '此備份目前無法還原 — 可能尚未完成或已損壞。',
        ],
        'delete' => [
            'title' => '刪除備份',
            'description' => '您確定要刪除 :backup 嗎？此操作無法復原。',
            'notification_success' => '備份已刪除',
            'notification_fail' => '刪除備份失敗',
            'notification_fail_body' => '無法連接到後端服務，請稍後再試。',
        ],
    ],
];
