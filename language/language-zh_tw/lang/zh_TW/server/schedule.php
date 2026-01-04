<?php

return [
    'title' => '排程',
    'new' => '建立新排程',
    'edit' => '編輯排程',
    'save' => '儲存排程',
    'delete' => '刪除排程',
    'import' => '匯入排程',
    'export' => '匯出排程',
    'name' => '排程名稱',
    'cron' => 'Cron 表達式',
    'status' => '狀態',
    'inactive' => '未啟用',
    'processing' => '處理中',
    'active' => '已啟用',
    'no_tasks' => '此排程中沒有任務',
    'run_now' => '立即執行',
    'online_only' => '僅在線上時執行',
    'last_run' => '上次執行時間',
    'next_run' => '下次執行時間',
    'never' => '從未執行',
    'cancel' => '取消',

    'only_online' => '僅在伺服器在線時執行？',
    'only_online_hint' => '只有當伺服器處於運行狀態時才執行此排程。',
    'enabled' => '啟用排程？',
    'enabled_hint' => '啟用後，此排程將會自動執行。',

    'cron_body' => '請注意，Cron 表達式使用 UTC 時間。',
    'cron_timezone' => '您的時區 (:timezone) 的下次執行時間：<b> :next_run </b>',

    'time' => [
        'minute' => '分',
        'hour' => '時',
        'day' => '日',
        'week' => '週',
        'month' => '月',
        'day_of_month' => '日期',
        'day_of_week' => '星期',

        'hourly' => '每小時',
        'daily' => '每天',
        'weekly_mon' => '每週 (週一)',
        'weekly_sun' => '每週 (週日)',
        'monthly' => '每月',
        'every_min' => '每 x 分鐘',
        'every_hour' => '每 x 小時',
        'every_day' => '每 x 天',
        'every_week' => '每 x 週',
        'every_month' => '每 x 個月',
        'every_day_of_week' => '每 x 個工作日',

        'every' => '每',
        'minutes' => '分鐘',
        'hours' => '小時',
        'days' => '天',
        'months' => '月',

        'monday' => '星期一',
        'tuesday' => '星期二',
        'wednesday' => '星期三',
        'thursday' => '星期四',
        'friday' => '星期五',
        'saturday' => '星期六',
        'sunday' => '星期日',
    ],

    'tasks' => [
        'title' => '任務',
        'create' => '新增任務',
        'limit' => '已達任務數量上限',
        'action' => '動作',
        'payload' => '內容',
        'time_offset' => '時間延遲',
        'seconds' => '秒',
        'continue_on_failure' => '即使失敗仍繼續執行',

        'actions' => [
            'title' => '動作',
            'power' => [
                'title' => '傳送電源指令',
                'action' => '電源動作',
                'start' => '啟動',
                'stop' => '停止',
                'restart' => '重啟',
                'kill' => '強制終止',
            ],
            'command' => [
                'title' => '傳送指令',
                'command' => '指令',
            ],
            'backup' => [
                'title' => '建立備份',
                'files_to_ignore' => '忽略的檔案',
            ],
            'delete' => [
                'title' => '刪除檔案',
                'files_to_delete' => '要刪除的檔案',

            ],
        ],
    ],

    'notification_invalid_cron' => 'Cron 表達式無效！',

];
