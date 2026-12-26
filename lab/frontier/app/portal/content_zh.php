<?php
// 中文版內容包（ROSTER terminal）。由 Docker build ARG LANG 在建置時選擇，
// 執行中的程式碼完全不判斷語言，只是照著建置出來的 content.php 顯示。

$DEPENDENT_INDEX = array(
    array('name' => 'Eli Okafor', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-11902',
          'status' => '結案 - 死亡（醫療原因，6 歲）', 'image' => 'case_okafor.png',
          'transfer_ref' => 'SPINDLE-7-0119'),
    array('name' => 'Talia Wren', 'colony' => 'Madrigal', 'case_ref' => 'OCPA-R4-11944',
          'status' => '結案 - 死亡（醫療原因，6 歲）', 'image' => 'case_wren.png',
          'transfer_ref' => 'SPINDLE-7-0142'),
    array('name' => 'Dominic Farrow', 'colony' => 'Skopje', 'case_ref' => 'OCPA-R4-11887',
          'status' => '結案 - 死亡（醫療原因，6 歲）', 'image' => 'case_farrow.png',
          'transfer_ref' => 'SPINDLE-7-0087'),
    array('name' => 'Priya Anand', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-12210',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_anand.png'),
    array('name' => 'Marcus Webb', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-12551',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_webb.png'),
    array('name' => 'Dana Song', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-12608',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_song.png'),
    array('name' => 'Theo Alvarez', 'colony' => 'Eridanus II', 'case_ref' => 'OCPA-R4-12439',
          'status' => '結案 - 家屬已遷離殖民地', 'image' => 'case_alvarez.png'),
    array('name' => 'Ines Halloran', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-18204',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_halloran.png'),
    array('name' => 'Tobias Renner', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-18366',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_renner.png'),
    array('name' => 'Mei-Lin Tran', 'colony' => 'Emerald Cove', 'case_ref' => 'OCPA-R4-17212',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_tran.png'),
    array('name' => 'Yusuf Adeyemi', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-19027',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_adeyemi.png'),
    array('name' => 'Clara Nilsen', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-17730',
          'status' => '在案 - 監護人變更審核中', 'image' => 'case_nilsen.png'),
    array('name' => 'Oskar Lindqvist', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-16894',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_lindqvist.png'),
    array('name' => 'Amara Diallo', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-19555',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_diallo.png'),
    array('name' => 'Rafael Quiroga', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-18811',
          'status' => '結案 - 檔案重複，由第二區承辦', 'image' => 'case_quiroga.png'),
    array('name' => 'Hana Kobayashi', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-20318',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_kobayashi.png'),
    array('name' => 'Jonah Pruitt', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-17306',
          'status' => '結案 - 家屬已遷離殖民地', 'image' => 'case_pruitt.png'),
    array('name' => 'Sadia Rahman', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-20077',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_rahman.png'),
    array('name' => 'Leif Andersson', 'colony' => 'Emerald Cove', 'case_ref' => 'OCPA-R4-18642',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_andersson.png'),
    array('name' => 'Noor Haddad', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-20744',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_haddad.png'),
    array('name' => 'Victor Salinas', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-18290',
          'status' => '結案 - 監護權已恢復', 'image' => 'case_salinas.png'),
    array('name' => 'Grace Ellery', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-19312',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_ellery.png'),
    array('name' => 'Emre Yildiz', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-17488',
          'status' => '在案 - 地址查證逾期', 'image' => 'case_yildiz.png'),
    array('name' => 'Lucia Ferrante', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-21163',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_ferrante.png'),
    array('name' => 'Daniel Achterberg', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-16577',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_achterberg.png'),
);

$NAV = array(
    'home' => '首頁',
    'search' => '被扶養人狀態索引',
    'ping' => '網路診斷',
    'notes' => '支援工單',
    'services' => '大樓服務',
);

// Routed but not in the navigation - see index.php.
$UNLISTED = array(
    'upload' => '案件檔案收件',
);

// base is the typical response time in ms that the status chart varies around.
$SERVICES = array(
    array('name' => 'ROSTER Terminal', 'status' => 'ok', 'base' => 38),
    array('name' => 'Webmail Gateway', 'status' => 'ok', 'base' => 52),
    array('name' => 'LEDGER Sync', 'status' => 'ok', 'base' => 117),
    array('name' => '案件檔案收件', 'status' => 'degraded', 'base' => 640),
);

$TIPS = array(
    '案件編號格式為 OCPA-R{區域}-{5 位數字}。常用查詢建議加入書籤，不用每次重新搜尋。',
    '終端機閒置 20 分鐘後 session 會過期。離開座位前請先儲存案件筆記。',
    '支援工單只在平日上班時間由 Systems 監看。緊急存取問題請直接到 Building 2 服務台。',
    '掃描檔超過 25MB 上傳可能會逾時。大型案件檔案請先拆分再送出。',
);

$NOTICES = array(
    array('date' => '2555-03-20', 'from' => 'facilities', 'text' => '裝卸碼頭攝影機仍未恢復，廠商已來過兩次。送貨請按門鈴，不要對著鏡頭揮手。'),
    array('date' => '2555-03-19', 'from' => 'hr', 'text' => '年度識別證重拍週 - 報名表在 Building 2 設施服務台。'),
    array('date' => '2555-03-18', 'from' => 'systems', 'text' => '排定維護時段，週日 0200-0400 - 終端機可能短暫無法使用。'),
    array('date' => '2555-03-17', 'from' => 'facilities', 'text' => 'Building 3 樓梯間拾獲灰色兒童手套一隻（左手），週五前可至設施服務台認領。'),
    array('date' => '2555-03-16', 'from' => 'hr', 'text' => 'Tribute 訪視的差旅報支需附收據正本。收據的照片不是收據。'),
    array('date' => '2555-03-14', 'from' => 'facilities', 'text' => '員工餐廳週四 1100-1400 深度清潔暫停開放。二樓、四樓自動販賣機不受影響。'),
    array('date' => '2555-03-13', 'from' => 'security', 'text' => 'C 停車場閘門尾隨進入的情況又變多了。一張識別證只過一個人，熟人也一樣。'),
    array('date' => '2555-03-11', 'from' => 'facilities', 'text' => 'Building 3 電梯檢查，週三 0800-1200 - 該時段請改走東側樓梯。'),
    array('date' => '2555-03-09', 'from' => 'facilities', 'text' => 'Building 4 停水，週二 0600-0900 - 詳情請見支援工單。'),
    array('date' => '2555-03-08', 'from' => 'records', 'text' => 'Gao 的地址查證信本週寄出，22 日前電話等候時間會比較長。'),
    array('date' => '2555-03-06', 'from' => 'facilities', 'text' => 'C 停車場路面整修完工。標準核可停車證即日恢復使用。'),
    array('date' => '2555-03-04', 'from' => 'systems', 'text' => '2B 會議室的時鐘快十一分鐘。它沒有連網，我們也不知道怎麼調。'),
    array('date' => '2555-02-27', 'from' => 'records', 'text' => '提醒：案件檔案收件是唯一能為既有案件新增或補正文件的管道。Records 不會受理透過其他管道收到的文件。'),
    array('date' => '2555-02-24', 'from' => 'security', 'text' => '3 月 1 日起訪客掛繩改為綠色，藍色請交回任一櫃台。'),
    array('date' => '2555-02-19', 'from' => 'hr', 'text' => '第四區季度全體會議改到 25 日，時間地點不變。'),
);

// Site cameras, looped recordings under assets/ui. No file: camera is down.
$CAMERAS = array(
    array('file' => 'cam_lobby', 'name' => 'Building 2 大廳', 'no' => '02'),
    array('file' => 'cam_grounds', 'name' => '中庭', 'no' => '05'),
    array('file' => 'cam_perimeter', 'name' => '北側圍界', 'no' => '07'),
    array('file' => 'cam_terminal', 'name' => '轉運站屋頂', 'no' => '11'),
    array('file' => '', 'name' => '裝卸碼頭', 'no' => '09'),
);

// Leaves every `every` minutes, first at `offset` past midnight.
$SHUTTLES = array(
    array('line' => 'blue', 'route' => '藍線', 'to' => '轉運站', 'bay' => '1', 'every' => 20, 'offset' => 4, 'late' => 0),
    array('line' => 'blue', 'route' => '藍線', 'to' => 'C、D 停車場', 'bay' => '2', 'every' => 15, 'offset' => 9, 'late' => 0),
    array('line' => 'green', 'route' => '綠線', 'to' => 'Elysium City 市中心', 'bay' => '3', 'every' => 30, 'offset' => 12, 'late' => 6),
    array('line' => 'grey', 'route' => '灰線', 'to' => '太空港員工入口', 'bay' => '4', 'every' => 60, 'offset' => 41, 'late' => 0),
    array('line' => 'amber', 'route' => '黃線', 'to' => '住宅區 7 至 12 棟', 'bay' => '1', 'every' => 45, 'offset' => 33, 'late' => 0),
);

$MENU = array(
    '週一' => array('扁豆湯', '焗烤義大利麵', '烤恐鳥飯'),
    '週二' => array('番茄湯', '辣豆煲', '魚派，應該是魚'),
    '週三' => array('韭蔥馬鈴薯湯', '青菜拌麵', '燉恐鳥肉'),
    '週四' => array('只供應湯，廚房 1100 關閉', '冷三明治'),
    '週五' => array('蘑菇湯', '咖哩（微辣）', '咖哩（不微辣）', '剩下的恐鳥肉'),
);

$DIRECTORY = array(
    array('name' => '案件服務', 'ext' => '4100', 'where' => 'Building 4 一樓', 'hours' => '0730-1800'),
    array('name' => 'Records', 'ext' => '4120', 'where' => 'Building 4 二樓', 'hours' => '0800-1700'),
    array('name' => 'Records Compliance', 'ext' => '4128', 'where' => 'Building 4 二樓', 'hours' => '0800-1600'),
    array('name' => 'Systems', 'ext' => '4300', 'where' => 'Building 4 地下室', 'hours' => '0800-1700'),
    array('name' => '服務台', 'ext' => '4301', 'where' => 'Building 2 一樓', 'hours' => '0700-1900'),
    array('name' => '設施', 'ext' => '4400', 'where' => 'Building 2 一樓', 'hours' => '0600-1800'),
    array('name' => '保全櫃台', 'ext' => '4500', 'where' => 'Building 2 大廳', 'hours' => '24 h'),
    array('name' => '人資', 'ext' => '4610', 'where' => 'Building 3 二樓', 'hours' => '0830-1630'),
    array('name' => '薪資', 'ext' => '4615', 'where' => 'Building 3 二樓', 'hours' => '0900-1500'),
    array('name' => '差旅報支', 'ext' => '4618', 'where' => 'Building 3 二樓', 'hours' => '0900-1200'),
    array('name' => '收發室', 'ext' => '4440', 'where' => 'Building 2 地下室', 'hours' => '0700-1500'),
    array('name' => '員工餐廳', 'ext' => '4450', 'where' => 'Building 2 二樓', 'hours' => '0630-1430'),
    array('name' => '醫務室', 'ext' => '4700', 'where' => 'Building 3 一樓', 'hours' => '0800-1700'),
    array('name' => '口譯', 'ext' => '4180', 'where' => 'Building 4 一樓', 'hours' => '0900-1700'),
);

// Three are open, which is the number the home page gives.
$TICKETS = array(
    array('id' => 'SUP-3318', 'date' => '2555-03-18', 'state' => 'open', 'team' => 'Facilities', 'title' => '裝卸碼頭攝影機沒有訊號', 'log' => array(array('who' => 'Dock', 'text' => '0540 左右畫面中斷，電源燈還亮著。'), array('who' => 'Facilities', 'text' => '廠商換了線。廠商現在說不是線的問題。'))),
    array('id' => 'SUP-3315', 'date' => '2555-03-17', 'state' => 'open', 'team' => 'Systems', 'title' => '收件掃描器卡寬幅紙', 'log' => array(array('who' => 'Records', 'text' => '這週第三次。它會咬掉一角，然後說紙匣是空的。'), array('who' => 'Systems', 'text' => '滾輪已訂購，到貨前請先裁成標準寬度。'))),
    array('id' => 'SUP-3309', 'date' => '2555-03-14', 'state' => 'open', 'team' => 'Facilities', 'title' => 'Building 4 三樓：熱水只有滾燙一種', 'log' => array(array('who' => 'HR', 'text' => '沒有冷水，標示寫的是冷水。'), array('who' => 'Facilities', 'text' => '上週停水後閥件裝反了，已約週二水電。'))),
    array('id' => 'SUP-3301', 'date' => '2555-03-12', 'state' => 'closed', 'team' => 'Systems', 'title' => '週一早上索引搜尋很慢', 'log' => array(array('who' => 'Case Services', 'text' => '0900 以前要等八、九秒。'), array('who' => 'Systems', 'text' => '週末備份還沒跑完，已改到週六。'))),
    array('id' => 'SUP-3297', 'date' => '2555-03-11', 'state' => 'closed', 'team' => 'Facilities', 'title' => '2B 會議室有張椅子會自己下沉', 'log' => array(array('who' => 'Case Services', 'text' => '很慢。等你發現時已經看不到桌面了。'), array('who' => 'Facilities', 'text' => '已更換。請不要再把舊的搬回來。'))),
    array('id' => 'SUP-3290', 'date' => '2555-03-07', 'state' => 'closed', 'team' => 'Systems', 'title' => '預約行事曆顯示 Tribute 時間', 'log' => array(array('who' => 'HR', 'text' => '全體會議顯示成 0300。'), array('who' => 'Systems', 'text' => '更新把地區設定重設了。已全部修正，請重新登入。'))),
    array('id' => 'SUP-3284', 'date' => '2555-03-05', 'state' => 'closed', 'team' => 'Security', 'title' => 'C 停車場閘門誰都能開', 'log' => array(array('who' => 'Security', 'text' => '包括一台送貨無人機。'), array('who' => 'Facilities', 'text' => '感應器照到水窪裡自己的倒影，已重新調整角度。'))),
    array('id' => 'SUP-3279', 'date' => '2555-03-03', 'state' => 'closed', 'team' => 'Facilities', 'title' => '四樓咖啡機除垢燈亮', 'log' => array(array('who' => 'HR', 'text' => '從一月亮到現在。'), array('who' => 'Facilities', 'text' => '已除垢。燈是另一個問題。'))),
    array('id' => 'SUP-3266', 'date' => '2555-02-26', 'state' => 'closed', 'team' => 'Systems', 'title' => '二樓印表機印什麼都是淺灰色', 'log' => array(array('who' => 'Records', 'text' => '深色碳粉又沒了。'), array('who' => 'Systems', 'text' => '已核准換新機，三月到貨。'))),
    array('id' => 'SUP-3251', 'date' => '2555-02-20', 'state' => 'closed', 'team' => 'Security', 'title' => '東側樓梯讀卡機會嗶兩聲', 'log' => array(array('who' => 'Security', 'text' => '一聲是通過，兩聲是拒絕，這台兩種都來。'), array('who' => 'Systems', 'text' => '韌體已更新。'))),
);

$STATS = array(
    '在案被扶養人案件' => 142,
    '本季結案數' => 38,
    '待審核案件' => 6,
    '未結支援工單' => 3,
);

$STR = array(
    'lang' => 'zh-Hant',
    'html_title' => 'ROSTER，OCPA 第四區',
    'topbar' => 'UNSC OCPA 網路。僅限授權人員使用，所有活動均予記錄（Reg. 4 系統指令 09）。',
    'skip' => '跳至主要內容',
    'nav_label' => '主選單',
    'crumbs_label' => '目前位置',
    'crumb_root' => 'ROSTER',
    'session' => '工作階段：duty-terminal-04',
    'last_login' => '上次登入：2555-03-19 07:45',
    'footer_version' => 'ROSTER Terminal v2.1',
    'footer' => 'OCPA 第四區。案件資料請勿轉發至網外。',
    'stats_heading' => '案件統計',
    'status_ok' => '正常',
    'status_degraded' => '降級',
    'field_name' => '姓名',
    'file_card' => '檔案卡',
    'search_label' => '姓名、殖民地或案件編號',
    'upload_label' => '掃描文件',
    'ping_label' => '主機名稱或 IP',
    'page_title_not_found' => '找不到頁面',
    'brand_name' => 'ROSTER Terminal',
    'brand_sub' => 'OCPA · 第四區',
    'rail_system_status' => '系統狀態',
    'rail_terminal_tip' => '終端機小提示',

    // home
    'system_notices' => '系統公告',
    'quick_links' => '快速連結',
    'quicklink_search' => '被扶養人狀態索引',
    'quicklink_notes' => '支援工單',
    'quicklink_webmail' => 'Webmail',

    // search
    'field_colony' => '登記殖民地',
    'field_case_ref' => '案件編號',
    'field_status' => '狀態',
    'field_transfer_ref' => '內部轉移參照',
    'search_intro' => '可依被扶養人姓名、登記殖民地或案件編號查詢。',
    'search_submit' => '搜尋',
    'search_results_for' => '搜尋結果：',
    'search_no_results' => '目前索引裡查無符合條件的紀錄。',

    // upload
    'upload_intro' => '提交或補件既有案件的收件資料——掃描信件、醫療轉移紀錄，或補正結案文件。案件一旦結案，唯一能新增資料的方式就是透過這裡。',
    'upload_blocked_ext' => '收件被拒：不允許的檔案類型。',
    'upload_rejected' => '收件被拒：這個檔案看起來不是有效的掃描影像。',
    'upload_indexed' => '檔案已建檔：',
    'upload_failed' => '收件失敗。',
    'upload_submit' => '送出',

    // ping
    'ping_intro' => 'ROSTER 舊系統遷移時留下的工具。如果異常請聯絡 Systems。',
    'ping_submit' => 'Ping',
    'ping_invalid' => '主機名稱或 IP 格式不正確。',

    // notes
    'notes_link_welcome' => '新人須知（T. Reyes）',
    'notes_link_todo' => '待辦事項 — Systems',
    'notes_reyes_name' => 'T. Reyes',
    'notes_reyes_dept' => 'Systems · ROSTER / LEDGER',
    'notes_not_found' => '找不到檔案。',

    'page_not_found' => '找不到頁面。',

    // live parts
    'field_name_dept' => '單位',
    'topclock' => '本站時間',
    'nf_all' => '全部',
    'nf_facilities' => '設施',
    'nf_systems' => '系統',
    'nf_hr' => '人資',
    'nf_security' => '保全',
    'nf_records' => '紀錄',
    'notice_filter' => '公告來源',
    'pause_motion' => '暫停動態',
    'play_motion' => '播放動態',
    'map_heading' => '各殖民地案件',
    'map_help' => '點選殖民地可列出該地案件。拖曳可旋轉星圖，位置僅為示意。',
    'map_case' => '件',
    'map_cases' => '件',
    'browse' => '依殖民地瀏覽',
    'latency' => '最近兩分鐘回應時間',
    'cams_heading' => '園區攝影機',
    'cams_all' => '查看全部攝影機',
    'cam' => '攝影機',
    'cam_offline' => '無訊號。已回報，工單 SUP-3318。',
    'cam_enlarge' => '放大',
    'close' => '關閉',
    'services_intro' => '第四區園區的攝影機、接駁車、餐廳與分機。',
    'shuttle_heading' => '員工接駁車',
    'shuttle_route' => '路線',
    'shuttle_to' => '前往',
    'shuttle_bay' => '候車區',
    'shuttle_every' => '班距',
    'shuttle_every_n' => '每 %d 分鐘',
    'shuttle_next' => '下一班',
    'shuttle_status' => '狀態',
    'shuttle_in' => '%d 分',
    'shuttle_boarding' => '乘車中',
    'shuttle_ontime' => '準點',
    'shuttle_late' => '晚 %d 分',
    'menu_heading' => '本週餐點',
    'dir_heading' => '分機表',
    'dir_filter' => '單位或分機',
    'dir_ext' => '分機',
    'dir_where' => '位置',
    'dir_hours' => '服務時間',
    'dir_none' => '沒有符合的單位。',
    'queue_heading' => '工單列表',
    'queue_open' => '處理中',
    'queue_closed' => '已結案',
    'queue_only_open' => '只看處理中',
    'scan_reread' => '重新讀取掃描檔',
    'scan_reading' => '讀取區塊 %d / 96',
    'scan_failed' => '讀取失敗。來源媒體有 %d / 96 個區塊損毀。',
    'sort' => '排序',
);
