<?php

return [
    'title' => '系統健康',
    'results_refreshed' => '健康檢查結果已更新！',
    'checked' => '檢查結果來自 :time',
    'refresh' => '重新整理',
    'results' => [
        'cache' => [
            'label' => '快取 (Cache)',
            'ok' => '一切正常',
            'failed_retrieve' => "無法設定或讀取快取值。",
            'failed' => '快取發生錯誤：:error',
        ],
        'database' => [
            'label' => '資料庫',
            'ok' => '資料庫已連接',
            'failed' => "無法連接到資料庫：:error",
        ],
        'debugmode' => [
            'label' => '除錯模式 (Debug Mode)',
            'ok' => '除錯模式已停用',
            'failed' => '預期除錯模式為 :expected，但實際為 :actual！',
        ],
        'environment' => [
            'label' => '環境',
            'ok' => '環境已設定為 :actual',
            'failed' => '環境設定為 :actual，但預期為 :expected',
        ],
        'nodeversions' => [
            'label' => '節點版本',
            'ok' => '所有節點皆為最新版本',
            'failed' => ':all 個節點中有 :outdated 個節點過舊！',
            'no_nodes_created' => '尚未建立任何節點',
            'no_nodes' => '找不到節點',
            'all_up_to_date' => '全部皆為最新版本',
            'outdated' => ':all 個中有 :outdated 個過舊',
        ],
        'panelversion' => [
            'label' => '面板版本',
            'ok' => '面板為最新版本',
            'failed' => '安裝版本為 :currentVersion，但最新版本為 :latestVersion！',
            'up_to_date' => '最新',
            'outdated' => '過期',
        ],
        'schedule' => [
            'label' => '排程',
            'ok' => '一切正常',
            'failed_last_ran' => '排程上次執行是在 :time 分鐘前！',
            'failed_not_ran' => "排程尚未執行。",
        ],
        'useddiskspace' => [
            'label' => '磁碟空間',
        ],
    ],
    'checks' => [
        'successful' => '成功',
        'failed' => '失敗',
    ],
];
