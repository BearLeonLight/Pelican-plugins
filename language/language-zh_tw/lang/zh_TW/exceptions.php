<?php

return [
    'daemon_connection_failed' => '嘗試連接守護程序 (daemon) 時發生錯誤，回應代碼 HTTP/:code。此錯誤已記錄在系統日誌中。',
    'node' => [
        'servers_attached' => '如果有伺服器連接到此節點，則無法刪除該節點。',
        'error_connecting' => '無法連接到 :node，發生錯誤！',
        'daemon_off_config_updated' => '守護程序 (daemon) 設定<strong>已更新</strong>，但嘗試更新 daemon 上的設定檔時發生錯誤。您需要手動更新 config.yml 檔案以使變更生效。',
    ],
    'allocations' => [
        'server_using' => '此分配已被伺服器佔用。若要刪除，請先移除伺服器分配。',
        'too_many_ports' => '不支援一次新增超過 1000 個端口。',
        'invalid_mapping' => '端口 :port 的映射無效，無法處理。',
        'cidr_out_of_range' => 'CIDR 表示法僅允許 /25 到 /32 的遮罩範圍。',
        'port_out_of_range' => '端口必須介於 1024 到 65535 之間。',
    ],
    'egg' => [
        'delete_has_servers' => '如果有活躍的伺服器使用此 Egg，則無法刪除它。',
        'invalid_copy_id' => '您選擇用來複製腳本的 Egg 不存在，或者它本身也是從其他腳本複製而來的。',
        'has_children' => '此 Egg 是其他 Egg 的父級。在刪除此 Egg 之前，必須先刪除其子級。',
    ],
    'variables' => [
        'env_not_unique' => '環境變數 :name 對於此 Egg 的範圍必須是唯一的。',
        'reserved_name' => '環境變數 :name 為保留字，不允許指派！',
        'bad_validation_rule' => '驗證規則 ":rule" 不適用於此應用程式。',
    ],
    'importer' => [
        'json_error' => '解析 JSON 時發生錯誤：:error。',
        'file_error' => '提供的 JSON 檔案無效。',
        'invalid_json_provided' => '提供的 JSON 檔案格式不正確。',
    ],
    'subusers' => [
        'editing_self' => '您無法編輯自己的子使用者帳戶。',
        'user_is_owner' => '您無法將伺服器擁有者新增為子使用者。',
        'subuser_exists' => '擁有此電子郵件的使用者已被列為此伺服器的子使用者。',
    ],
    'databases' => [
        'delete_has_databases' => '如果資料庫主機仍有活躍的資料庫連接，則無法刪除它。',
    ],
    'tasks' => [
        'chain_interval_too_long' => '連鎖任務的最長等待時間為 15 分鐘！',
    ],
    'locations' => [
        'has_nodes' => '如果此位置有活躍的節點，則無法刪除它。',
    ],
    'users' => [
        'is_self' => '您無法刪除自己的使用者帳戶。',
        'has_servers' => '如果使用者擁有活躍的伺服器，則無法刪除該使用者。請先刪除其伺服器，然後再試一次。',
        'node_revocation_failed' => '無法撤銷 <a href=":link">節點 #:node</a> 上的金鑰。:error',
    ],
    'deployment' => [
        'no_viable_nodes' => '找不到符合自動部署需求的節點。',
        'no_viable_allocations' => '找不到符合自動部署需求的分配。',
    ],
    'api' => [
        'resource_not_found' => '此伺服器上不存在您請求的資源。',
    ],
    'mount' => [
        'servers_attached' => '掛載點必須在沒有伺服器使用時才能刪除。',
    ],
    'server' => [
        'marked_as_failed' => '此伺服器的安裝尚未完成，請稍後再試。',
    ],
];
