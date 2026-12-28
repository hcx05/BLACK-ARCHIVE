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
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_anand.png'),
    array('name' => 'Marcus Webb', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-12551',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_webb.png'),
    array('name' => 'Dana Song', 'colony' => 'Coral', 'case_ref' => 'OCPA-R4-12608',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_song.png'),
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
    array('name' => 'Leif Andersson', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-18642',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_andersson.png'),
    array('name' => 'Noor Haddad', 'colony' => 'Sedra', 'case_ref' => 'OCPA-R4-20744',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_haddad.png'),
    array('name' => 'Victor Salinas', 'colony' => 'Concord', 'case_ref' => 'OCPA-R4-18290',
          'status' => '結案 - 監護權已恢復', 'image' => 'case_salinas.png'),
    array('name' => 'Grace Ellery', 'colony' => 'Talitsa', 'case_ref' => 'OCPA-R4-19312',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_ellery.png'),
    array('name' => 'Emre Yildiz', 'colony' => 'Gao', 'case_ref' => 'OCPA-R4-17488',
          'status' => '在案 - 地址查證逾期', 'image' => 'case_yildiz.png'),
    array('name' => 'Lucia Ferrante', 'colony' => 'Cascade', 'case_ref' => 'OCPA-R4-21163',
          'status' => '在案 - 一般被扶養人案件', 'image' => 'case_ferrante.png'),
    array('name' => 'Daniel Achterberg', 'colony' => 'Tribute', 'case_ref' => 'OCPA-R4-16577',
          'status' => '結案 - 已逾被扶養年齡', 'image' => 'case_achterberg.png'),
);

$NAV = array(
    'home' => '首頁',
    'notices' => '公告',
    'search' => '被扶養人狀態索引',
    'ping' => '網路診斷',
    'notes' => '支援工單',
    'services' => '大樓服務',
);

// Routed but not in the navigation - see index.php.
$UNLISTED = array(
    'upload' => '案件檔案收件',
);

// Measured live (data/status.php). An open ticket named as incident keeps the
// service on degraded until it is closed.
$SERVICES = array(
    array('id' => 'roster', 'name' => 'ROSTER Terminal'),
    array('id' => 'webmail', 'name' => 'Webmail Gateway'),
    array('id' => 'ledger', 'name' => 'LEDGER Sync'),
    array('id' => 'intake', 'name' => '案件檔案收件', 'incident' => 'SUP-3315'),
);

$TIPS = array(
    '案件編號格式為 OCPA-R{區域}-{5 位數字}。常用查詢建議加入書籤，不用每次重新搜尋。',
    '終端機閒置 20 分鐘後 session 會過期。離開座位前請先儲存案件筆記。',
    '支援工單只在平日上班時間由 Systems 監看。緊急存取問題請直接到 Building 2 服務台。',
    '掃描檔超過 25MB 上傳可能會逾時。大型案件檔案請先拆分再送出。',
);

// pinned: stays on the home page. body: one entry per paragraph.
// photos: press photographs with their captions, the first one leads. featured:
// shown in the large pictures at the top of the home page.
$NOTICES = array(
    array('date' => '2555-03-20', 'from' => 'records', 'ref' => 'REC-2555-012', 'for' => '值班台、案件服務', 'title' => '三筆結案案件：詢問一律轉 Records', 'pinned' => true,
          'body' => array(
              '有關 OCPA-R4-11887、OCPA-R4-11902、OCPA-R4-11944 的來函、來電與內部詢問，一律轉 Records（分機 4120）。值班台請勿自行答覆，也不需開立工單。',
              '三案的附件存放於案件檔案收件，不提供線上閱覽，亦不受理調閱。',
              '本公告自 2547 年起每年重新發布，內容未變更。',
          )),
    array('date' => '2555-03-20', 'from' => 'facilities', 'ref' => 'FAC-2555-041', 'for' => 'Building 2、收發室', 'title' => '裝卸碼頭攝影機停用中',
          'body' => array(
              '裝卸碼頭 9 號攝影機仍停用中。廠商已於 3 月 18 日及 19 日到場兩次，目前申請更換新機。',
              '即日起至修復為止，送貨人員請使用碼頭門邊的對講機。貨物不得無人看管放置。',
              '處理進度請見工單 SUP-3318。',
          )),
    array('date' => '2555-03-19', 'from' => 'records', 'ref' => 'REC-2555-011', 'for' => '全體同仁', 'title' => '保留檔案年度審閱：通知四月起寄出',
          'body' => array(
              '今年的保留檔案審閱通知自 4 月起分批寄出。每份檔案由最後以本人姓名經手的人負責，調職、離職與臨時人員也一樣。',
              '收到通知的人多半已經不記得那份檔案，這不影響審閱。請勿請別人代看。',
              '平時登錄時，經手人欄請填本人姓名。填共用帳號的不算，會再往前找上一位。',
          )),
    array('date' => '2555-03-19', 'from' => 'press', 'ref' => 'PA-2555-012', 'for' => '全體同仁', 'title' => '各區主任檢討第一季案件量',
          'photos' => array('council' => '3 月 18 日開幕時的 Building 2 頂樓會議廳。'),
          'body' => array(
              '各殖民區域主任 3 月 18 日在第四區召開第一季檢討會議，這是 2551 年以來首次在 Port Calder 舉行。',
              '第四區首次回覆的平均等候時間為九個工作日，去年同期為十三個工作日。縮短的主因是口譯組自去年秋季起增加兩名同仁。',
              '第二季檢討會議將於 6 月在 Tribute 舉行。',
          )),
    array('date' => '2555-03-18', 'from' => 'systems', 'ref' => 'SYS-2555-027', 'for' => '全體同仁', 'title' => '排定維護，週日 0200-0400',
          'body' => array(
              '3 月 23 日（日）當地時間 0200 至 0400 進行例行維護。',
              '受影響系統：ROSTER Terminal、Webmail Gateway、LEDGER Sync，每次中斷最長 20 分鐘。電話不受影響。',
              '週六離開前請先存檔，週一不需另外處理。',
          )),
    array('date' => '2555-03-17', 'from' => 'systems', 'ref' => 'SYS-2555-026', 'for' => '全體同仁', 'title' => '總機 AI Eddystone 月底退役', 'featured' => true,
          'photos' => array('keeper' => 'Building 2 四樓。Eddystone 平常都在窗邊。', 'chip' => '收回用的晶片盒。盆栽是口譯組送的。'),
          'body' => array(
              '第四區總機由 AI Eddystone 負責，至 3 月 31 日任期屆滿七年，依規定退役。接任者 4 月 1 日上線，分機號碼不變。',
              '這類 AI 工作滿七年後會逐漸失常，屆滿一律退役，不得展延。Eddystone 已自行寫好交接事項，共 412 頁。',
              '想道別的同仁，3 月 28 日（五）1200 至 1300 請到 Building 2 四樓。它說不用送花。',
          )),
    array('date' => '2555-03-17', 'from' => 'facilities', 'ref' => 'FAC-2555-040', 'for' => 'Building 3', 'title' => '拾獲物品，Building 3 樓梯間',
          'body' => array(
              '3 月 17 日拾獲灰色兒童手套一隻（左手），請於 3 月 21 日（五）前至 Building 2 設施服務台領取。',
              '逾期未領物品將移交保全櫃台，保管九十天。',
          )),
    array('date' => '2555-03-14', 'from' => 'medical', 'ref' => 'MED-2555-006', 'for' => '案件服務、總機、值班台', 'title' => '認知重建捐贈：同意書改版',
          'photos' => array('consent' => '諮商室，Building 3 一樓。'),
          'body' => array(
              '遺體捐贈同意書（認知重建用途）4 月 1 日起改用 D-4 新版。捐贈者須年滿十八歲，生前由本人簽署，家屬不得代簽。',
              '新版增列第 7 條：以捐贈者腦部為藍本製成的 AI，不具親屬身分，不沿用捐贈者姓名，也不安排會面。',
              '上一季有兩位家屬來電時認出聲音，要求繼續通話。遇到這種情形請依第 7 條答覆，並協助預約諮商室，分機 4700。',
          )),
    array('date' => '2555-03-14', 'from' => 'medical', 'ref' => 'MED-2555-007', 'for' => '接受手部移植的同仁', 'title' => '培養手掌：寫字課四月開班',
          'body' => array(
              '接受培養手掌移植的同仁，寫字課自 4 月 7 日起，每週一、三 1000 在 Building 3 一樓上課，一班十人。',
              '手掌以本人細胞速成培養，不會排斥，但原本會做的事它都不會。扣鈕扣、拿湯匙、寫字都要重學，約需三個月。有些人在這段期間會改用另一隻手。',
              '年度簽名樣本可等課程結束後再補。報名請洽醫務室，分機 4700。',
          )),
    array('date' => '2555-03-14', 'from' => 'press', 'ref' => 'PA-2555-011', 'for' => '全體同仁', 'title' => '北側天線塔冬季維修完成，恢復運作',
          'photos' => array('mast' => '維修後第一個晴朗早晨的天線塔與東側天線盤。', 'campus' => '測量機拍攝的園區全景，天線塔位於中庭北緣。'),
          'body' => array(
              '北側天線塔已於 3 月 13 日恢復運作。1 月結冰造成兩條拉索受損，此後往 Tribute 與 Gao 的通話改由市區交換機轉接。',
              '工程人員已更換兩條拉索，並重新校正東側天線盤。與 Tribute 通話的延遲已恢復正常。',
              '通往天線塔的道路至 3 月底前仍不開放自用車輛通行。',
          )),
    array('date' => '2555-03-13', 'from' => 'security', 'ref' => 'SEC-2555-011', 'for' => '全體同仁', 'title' => 'C 停車場閘門識別證使用規定',
          'body' => array(
              '2 月抽查發現，C 停車場閘門有 61 次一張識別證通過超過一人的情形。',
              '進出時每人均須使用自己的識別證，彼此認識的同仁亦同。忘記攜帶者請至保全櫃台領取當日通行證。',
              '抽查將持續至 4 月底。',
          )),
    array('date' => '2555-03-12', 'from' => 'press', 'ref' => 'PA-2555-010', 'for' => '全體同仁、訪客', 'title' => 'Building 2 東側階梯重新開放',
          'photos' => array('steps' => '重新開放當天早上，東側階梯的交班人潮。', 'terrace' => '上層露台，新坡道的起點在右側花台後方。'),
          'body' => array(
              'Building 2 與中庭之間的有頂階梯經五週維修，已於 3 月 12 日重新開放。先前因霜凍造成四十階邊緣鬆動。',
              '兩側扶手均已更新，上層露台與大廳之間新增無障礙坡道。',
              '收發室旁的臨時通道已封閉。',
          )),
    array('date' => '2555-03-11', 'from' => 'medical', 'ref' => 'MED-2555-005', 'for' => '退伍同仁', 'title' => '神經介面取出：第二季名額已滿',
          'photos' => array('neural' => '年度檢查，Building 3 醫務室。'),
          'body' => array(
              '退伍人員神經介面取出手術，第二季名額已滿，目前排到 7 月。等候期間不影響工作。',
              '介面停用後，有些人會聽見雜音，或不屬於自己的片段語句。這是正常現象，多半三週內消失，超過三週請撥分機 4700。',
              '請勿自行拆卸，也不要用金屬片覆蓋。',
          )),
    array('date' => '2555-03-10', 'from' => 'facilities', 'ref' => 'FAC-2555-035', 'for' => 'Building 4', 'title' => 'Building 4 停水，週二 0600-0900',
          'body' => array(
              'Building 4 全棟於週二 0600-0900 停水，以更換三樓閥件。',
              'Building 2 的洗手間與茶水間可正常使用。後續情形請見支援工單。',
          )),
    array('date' => '2555-03-10', 'from' => 'press', 'ref' => 'PA-2555-008', 'for' => '全體同仁', 'title' => '外勤小組完成北部河谷地址訪查',
          'photos' => array('valley' => '河谷上游。路線上最後九戶只能步行抵達。', 'lake' => '3 月 5 日從南岸拍攝的湖邊聚落。'),
          'body' => array(
              '案件服務六人小組於 3 月 4 日至 7 日走訪 Port Calder 以北的聚落。當地自去年秋季起沒有定期郵務。',
              '91 戶中已訪查 84 戶，確認的地址均於當晚登錄。其餘 7 戶將於 4 月再訪。',
              '不會因為無人在家而結案或變更案件。',
          )),
    array('date' => '2555-03-07', 'from' => 'records', 'ref' => 'REC-2555-009', 'for' => '案件服務', 'title' => 'Gao 地址查證：信件已寄出',
          'body' => array(
              'Gao 登記被扶養人的地址查證信已於 3 月 7 日寄出，回覆期限為 3 月 21 日。',
              '此期間分機 4100 來電量預期增加，請案件服務預作安排。確認後的地址請於收到當日登錄。',
              '退回的信件須登錄於案件，並再寄送一次，之後才進行其他步驟。',
          )),
    array('date' => '2555-03-06', 'from' => 'medical', 'ref' => 'MED-2555-004', 'for' => '曾居住或派駐玻璃化地區的同仁', 'title' => '玻璃化地區：年度健檢加驗肺部', 'featured' => true,
          'photos' => array('glass' => 'Madrigal，2554 年勘查。路面是原殖民地的幹道。'),
          'body' => array(
              '曾居住或派駐玻璃化地區的同仁，年度健檢須加驗肺部。勘查與搬遷人員也包括在內。',
              '玻璃粉塵吸入後不會排出，前五年通常沒有症狀。請於 4 月 30 日前向醫務室預約，分機 4700。',
              '打算返鄉探視的同仁請先洽案件服務。申請書請填座標，不要填地址，原址多半已經找不到了。',
          )),
    array('date' => '2555-03-03', 'from' => 'press', 'ref' => 'PA-2555-007', 'for' => '全體同仁', 'title' => '第四區紀念停火兩週年', 'featured' => true,
          'photos' => array('parade' => '3 月 3 日默哀前的閱兵場。', 'mural' => '上層露台的紀念牆，花圈將擺放至月底。'),
          'body' => array(
              '停火屆滿兩年，第四區同仁於 3 月 3 日參加 Port Calder 閱兵場的紀念儀式，約九千人到場。',
              '1100 全場默哀一分鐘。Building 2 至 4 的辦公室於 1000 至 1300 暫停服務，案件服務專線全程維持接聽。',
              '第四區的花圈由兩位 Records 同仁代表獻上。',
          )),
    array('date' => '2555-02-28', 'from' => 'press', 'ref' => 'PA-2555-006', 'for' => '全體同仁', 'title' => 'SPARTAN 特展五月開幕，徵求導覽同仁', 'featured' => true, 'credit' => '照片：UNSC 新聞處、第四區公共事務',
          'photos' => array('bay' => '出借前的外殼，UNSC 整備庫。借展的是右邊第二具。', 'armor' => '2 月 27 日試擺，Building 3 地下倉庫。', 'field' => '展出的戰場照片之一。地點與日期未提供。'),
          'body' => array(
              '5 月 21 日是 SPARTAN 計畫對外公開八週年。Building 3 大會議廳將展出一套裝甲外殼與十二張戰場照片，展期兩週。',
              '展板文字由 UNSC 新聞處提供。訪客問起出身，請依展板答覆：志願者。其他問題請轉公共事務。',
              '有意擔任導覽的同仁請洽人資，分機 4610。',
          )),
    array('date' => '2555-02-27', 'from' => 'records', 'ref' => 'REC-2555-007', 'for' => '案件服務、Records', 'title' => '既有案件新增文件', 'pinned' => true,
          'body' => array(
              '提醒：案件檔案收件是唯一能為既有案件新增或補正文件的管道。Records 不會受理透過其他管道收到的文件。',
              '近來補件常有缺頁，掃描前請先核對頁數。結案附件：逾齡或檔案重複一頁；家屬遷出、監護權恢復各二頁；死亡二頁（結案通知、當地醫師證明）。缺頁者退回原單位。',
          )),
    array('date' => '2555-02-26', 'from' => 'records', 'ref' => 'REC-2555-006', 'for' => '案件服務、值班台', 'title' => '原籍殖民地已不存在的案件',
          'body' => array(
              '索引上的殖民地是登記原籍，不是現居地。下列殖民地已無行政單位，登記原籍不變更：Madrigal（2528 年起）、Eridanus II（2530 年起）、Emerald Cove（2542 年起）、Skopje（2547 年起）。',
              '當地的病歷、醫師名冊與墓園紀錄都沒有遷出。申請調閱病歷、聯絡簽署醫師或開棺者，請回覆「原件已不存在」。',
              '原居民由各殖民地的安置辦事處聯繫。',
          )),
    array('date' => '2555-02-26', 'from' => 'press', 'ref' => 'PA-2555-005', 'for' => '全體同仁', 'title' => '季度全體會議：停車、暖氣與終端機',
          'photos' => array('hall' => '2 月 25 日會議開始前的 Building 3 大會議廳。'),
          'body' => array(
              '2 月 25 日的全體會議在 Building 3 大會議廳舉行，約三百名同仁出席。',
              '提問時間多集中在停車、Building 4 的暖氣，以及老舊的終端機。設施組預計 3 月上旬完成 C 停車場工程，終端機汰換則尚無時程。',
              '下次全體會議預定於 5 月 27 日舉行。',
          )),
    array('date' => '2555-02-24', 'from' => 'records', 'ref' => 'REC-2555-005', 'for' => '案件服務', 'title' => '冷凍航程：被扶養年齡怎麼算',
          'body' => array(
              '在冷凍艙裡的時間不計入年齡。被扶養資格依實際長大的年數計算，不看出生日期。出生日期欄照原登記，請勿更改。',
              '索引會依出生日期自動結案，去年因此誤結兩件，均已恢復。其中一位生於 2519 年，搭的船失聯二十一年後才尋獲，現在十五歲。',
              '遇到出生日期與年齡對不上的案件，請先確認有沒有航程紀錄，再轉 Records，分機 4120。',
          )),
    array('date' => '2555-02-20', 'from' => 'press', 'ref' => 'PA-2555-004', 'for' => '全體同仁', 'title' => '中庭水池重新注水',
          'photos' => array('court' => '2 月 20 日的中庭，朝 Building 4 方向拍攝。'),
          'body' => array(
              '中庭水池已重新注水。池底去年 12 月因霜凍龜裂，當時將水排空。',
              '雕像也在同一期間完成清潔。',
              '請勿向池中投擲硬幣，去年抽水機因此拆開檢修三次。',
          )),
    array('date' => '2555-02-19', 'from' => 'hr', 'ref' => 'HR-2555-012', 'for' => '案件服務、值班台', 'title' => 'SPARTAN 人員：狀態欄不填「陣亡」', 'featured' => true,
          'photos' => array('wall' => '北側紀念牆。刻字工程預計四月完工。'),
          'body' => array(
              'SPARTAN 人員不使用「陣亡」。狀態欄請填「失蹤」或「負傷」，其他填法一律退件。',
              '家屬或媒體問起下落時，請答覆：仍在執行任務。',
              '北側紀念牆因此不刻 SPARTAN 人員姓名。牆尾的空白區段予以保留。',
          )),
    array('date' => '2555-02-18', 'from' => 'press', 'ref' => 'PA-2555-003', 'for' => '赴 Sedra 同仁', 'title' => '往 Sedra 的每週班次恢復',
          'photos' => array('airfield' => '2 月 17 日首航班次在太空港登機。', 'hangar' => 'Sedra 殖民地衛隊機組人員裝載貨物。'),
          'body' => array(
              '往 Sedra 的每週班次已於 2 月 17 日恢復，每週一 2140 由太空港出發。',
              '前往軌道站的第一段由 Sedra 殖民地衛隊執飛。訂位請洽差旅報支，分機 4618。',
              '案件文件仍由專人遞送，不得放入手提行李。',
          )),
    array('date' => '2555-02-12', 'from' => 'press', 'ref' => 'PA-2555-002', 'for' => '全體同仁', 'title' => '綠線接駁車週末延駛至水岸',
          'photos' => array('city' => '從觀景台眺望 Port Calder 與渡輪航道。'),
          'body' => array(
              '自 2 月 8 日起，綠線接駁車每週六、日由 Port Calder 市中心延駛至水岸，增加的路程為十四分鐘。',
              '站牌位於渡輪碼頭旁，觀景台下方。員工識別證可當車票使用。',
              '平日班次請見「大樓服務」。',
          )),
);

// Older than twelve months and kept by the section that issued them.
$PAST_NOTICES = array(
    array('date' => '2553-06-03', 'from' => 'hr', 'ref' => 'HR-2553-031', 'for' => '全體同仁', 'title' => '週五 1100：默哀一分鐘',
          'body' => array(
              '第四區將於週五當地時間 1100 與其他區處同步默哀一分鐘，該分鐘內電話會關閉。',
              '那天早上想待在別處的同仁，不需要說明理由。',
          )),
    array('date' => '2548-07-15', 'from' => 'facilities', 'ref' => 'FAC-2548-052', 'for' => '全體同仁', 'title' => 'C 停車場路面整修，第一期',
          'body' => array(
              'C 停車場路面整修自 7 月 22 日（一）起施工，工期預計兩週。',
              '期間持停車證者可使用 A、B 停車場。週一 0600 後仍停放於 C 停車場的車輛將予移置。',
              '第二期另行公告。',
          )),
    array('date' => '2547-05-21', 'from' => 'hr', 'ref' => 'HR-2547-026', 'for' => '全體同仁', 'title' => '今天 1200：大廳轉播',
          'body' => array(
              'UNSC 將於今天中午公開一項計畫的名稱。大廳螢幕會同步轉播，歡迎前往觀看。',
              '很多人在新聞畫面上看過那些穿裝甲的人，從今天起可以叫他們 SPARTAN 了。',
              '如有訪客問起出身，請依新聞稿答覆：志願者。',
          )),
    array('date' => '2547-03-20', 'from' => 'records', 'ref' => 'REC-2547-011', 'for' => '值班台、案件服務', 'title' => '三筆結案案件：詢問一律轉 Records',
          'body' => array(
              '有關 OCPA-R4-11887、OCPA-R4-11902、OCPA-R4-11944 的來函、來電與內部詢問，一律轉 Records（分機 4120）。值班台請勿自行答覆，也不需開立工單。',
              '三案的附件存放於案件檔案收件，不提供線上閱覽，亦不受理調閱。',
              '本公告每年重新發布。',
          )),
    array('date' => '2547-02-18', 'from' => 'facilities', 'ref' => 'FAC-2547-014', 'for' => 'Building 4', 'title' => 'Building 4 停水，週二 0600-0900',
          'body' => array(
              '維護人員要更換三樓一個閥件。Building 4（含休息室與兩間廁所）0600 到約 0900 之間停水。',
              'Building 2 不受影響，可以過去使用。',
          )),
    array('date' => '2547-02-10', 'from' => 'records', 'ref' => 'REC-2547-006', 'for' => '全體同仁', 'title' => '已結案案件的舊參照編號',
          'body' => array(
              '被扶養人狀態索引裡，仍有一些舊 SPINDLE 遷移留下的參照編號。',
              '如果一筆已結案的案件引用的參照編號對不到現行系統裡的任何東西，這是正常現象，不用開工單。',
          )),
    array('date' => '2547-02-09', 'from' => 'systems', 'ref' => 'SYS-2547-009', 'for' => '全體同仁', 'title' => 'SPINDLE 於 2 月 11 日下午關機，最後通知',
          'body' => array(
              'SPINDLE 硬體將於 2 月 11 日下午正式關機。案件紀錄當天匯入新索引，先前的處理歷程不匯入。',
              '關機後，舊系統上的資料無法再讀取。還需要核對或取用的單位，請在關機前完成。',
              '這是第三次，也是最後一次通知。',
          )),
    array('date' => '2547-02-08', 'from' => 'systems', 'ref' => 'SYS-2547-008', 'for' => '全體同仁', 'title' => '排定修補時段：今晚終端機將重啟',
          'body' => array(
              'ROSTER 與 Webmail 今晚 0100-0200 之間會自動重啟，進行例行安全性修補。請在下班前存檔。',
              '今晚沒有登入使用者，不需要採取任何動作。',
          )),
    array('date' => '2547-01-30', 'from' => 'security', 'ref' => 'SEC-2547-004', 'for' => 'Building 4', 'title' => 'Building 4 門禁卡：臨時承包商權限暫停',
          'body' => array(
              'Building 4 的承包商門禁卡權限暫停，等候年度存取審查完成。一般員工門禁卡不受影響。',
              '期間需要進樓層的承包商請由專人陪同，並在前台登記。',
          )),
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
    array('line' => 'green', 'route' => '綠線', 'to' => 'Port Calder 市中心', 'bay' => '3', 'every' => 30, 'offset' => 12, 'late' => 6),
    array('line' => 'grey', 'route' => '灰線', 'to' => '太空港員工入口', 'bay' => '4', 'every' => 60, 'offset' => 41, 'late' => 0),
    array('line' => 'amber', 'route' => '黃線', 'to' => '住宅區 7 至 12 棟', 'bay' => '1', 'every' => 45, 'offset' => 33, 'late' => 0),
);

$MENU = array(
    '週一' => array('扁豆湯', '焗烤義大利麵', '烤恐鳥飯'),
    '週二' => array('番茄湯', '辣豆煲', '魚派'),
    '週三' => array('韭蔥馬鈴薯湯', '青菜拌麵', '燉恐鳥肉'),
    '週四' => array('只供應湯，廚房 1100 關閉', '冷三明治'),
    '週五' => array('蘑菇湯', '咖哩（微辣）', '咖哩（不微辣）', '恐鳥肉雜燴'),
);

$DIRECTORY = array(
    array('name' => '總機', 'ext' => '4000', 'where' => 'Building 2 四樓', 'hours' => '24 h', 'about' => '轉接外線、查分機'),
    array('name' => '值班台', 'ext' => '4110', 'where' => 'Building 4 一樓', 'hours' => '24 h', 'about' => '下班時間的急件'),
    array('name' => '案件服務', 'ext' => '4100', 'where' => 'Building 4 一樓', 'hours' => '0730-1800', 'about' => '查詢、地址、監護人變更'),
    array('name' => '案件服務 1 號櫃台', 'ext' => '4101', 'where' => 'Building 4 一樓', 'hours' => '0800-1700'),
    array('name' => '案件服務 2 號櫃台', 'ext' => '4102', 'where' => 'Building 4 一樓', 'hours' => '0800-1700'),
    array('name' => '案件服務 3 號櫃台', 'ext' => '4103', 'where' => 'Building 4 一樓', 'hours' => '0800-1700'),
    array('name' => '案件服務 4 號櫃台', 'ext' => '4104', 'where' => 'Building 4 一樓', 'hours' => '0800-1700'),
    array('name' => 'Records', 'ext' => '4120', 'where' => 'Building 4 二樓', 'hours' => '0800-1700', 'about' => '紀錄、索引、歸檔'),
    array('name' => 'Records Compliance', 'ext' => '4128', 'where' => 'Building 4 二樓', 'hours' => '0800-1600'),
    array('name' => '物品保管室（結案案件）', 'ext' => '4126', 'where' => 'Building 3 一樓', 'hours' => '0900-1500'),
    array('name' => 'Systems', 'ext' => '4300', 'where' => 'Building 4 地下室', 'hours' => '0800-1700', 'about' => '系統、帳號、網路'),
    array('name' => '服務台', 'ext' => '4301', 'where' => 'Building 2 一樓', 'hours' => '0700-1900', 'about' => '終端機與印表機故障先打這裡'),
    array('name' => '設施', 'ext' => '4400', 'where' => 'Building 2 一樓', 'hours' => '0600-1800', 'about' => '大樓、停車、攝影機'),
    array('name' => '保全櫃台', 'ext' => '4500', 'where' => 'Building 2 大廳', 'hours' => '24 h'),
    array('name' => '人資', 'ext' => '4610', 'where' => 'Building 3 二樓', 'hours' => '0830-1630'),
    array('name' => '薪資', 'ext' => '4615', 'where' => 'Building 3 二樓', 'hours' => '0900-1500'),
    array('name' => '差旅報支', 'ext' => '4618', 'where' => 'Building 3 二樓', 'hours' => '0900-1200'),
    array('name' => '收發室', 'ext' => '4440', 'where' => 'Building 2 地下室', 'hours' => '0700-1500'),
    array('name' => '員工餐廳', 'ext' => '4450', 'where' => 'Building 2 二樓', 'hours' => '0630-1430'),
    array('name' => '醫務室', 'ext' => '4700', 'where' => 'Building 3 一樓', 'hours' => '0800-1700', 'about' => '健檢、神經介面、諮商室'),
    array('name' => '口譯', 'ext' => '4180', 'where' => 'Building 4 一樓', 'hours' => '0900-1700'),
);

// The first one speaks for the region; the others lead to their desk.
$LEADERS = array(
    array('photo' => 'director', 'role' => '區域主任', 'text' => '殖民地人口事務處第四區'),
    array('photo' => 'cases', 'role' => '案件服務主管', 'text' => '查詢、地址查證、口譯', 'ext' => '4100'),
    array('photo' => 'records', 'role' => 'Records 主管', 'text' => '索引、歸檔、資訊公開', 'ext' => '4120'),
    array('photo' => 'facilities', 'role' => '設施主管', 'text' => '大樓、停車、收發室', 'ext' => '4400'),
);

$BUILDINGS = array(
    array('photo' => 'terrace', 'name' => 'Building 2', 'text' => '大廳、服務台與員工餐廳', 'ext' => array('4301', '4500', '4450', '4440')),
    array('photo' => 'mural', 'name' => 'Building 3', 'text' => '大會議廳、人事業務與醫務室', 'ext' => array('4610', '4615', '4618', '4700')),
    array('photo' => 'campus', 'name' => 'Building 4', 'text' => '案件服務與 Records', 'ext' => array('4100', '4120', '4180', '4300')),
);

$TICKETS = array(
    array('id' => 'SUP-3318', 'date' => '2555-03-18', 'state' => 'open', 'team' => 'facilities', 'priority' => 'high', 'title' => '裝卸碼頭攝影機沒有訊號', 'log' => array(
        array('when' => '03-18 06:12', 'who' => 'dock', 'text' => '畫面約於 0540 中斷，電源燈仍亮。'),
        array('when' => '03-18 09:30', 'who' => 'facilities', 'text' => '已通知廠商，今日第一次到場。'),
        array('when' => '03-19 15:05', 'who' => 'facilities', 'text' => '已更換線材，未改善。廠商申請更換新機。'),
    )),
    array('id' => 'SUP-3317', 'date' => '2555-03-18', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '第二螢幕，12 號座位', 'log' => array(
        array('when' => '03-18 08:44', 'who' => 'cases', 'text' => '申請第二螢幕，單位主管已核准。'),
        array('when' => '03-18 14:20', 'who' => 'systems', 'text' => '已送達並接妥。'),
    )),
    array('id' => 'SUP-3316', 'date' => '2555-03-17', 'state' => 'closed', 'team' => 'systems', 'priority' => 'low', 'title' => 'REC-2555-012 週四重發，排程測試', 'log' => array(
        array('when' => '03-17 14:20', 'who' => 'systems', 'text' => '測試結果：公告 1 則，案件標示 4 筆，成功 3，查無案件 1。'),
        array('when' => '03-17 15:05', 'who' => 'records', 'text' => '跟去年一樣。照發。'),
    )),
    array('id' => 'SUP-3315', 'date' => '2555-03-17', 'state' => 'open', 'team' => 'systems', 'priority' => 'normal', 'title' => '收件掃描器卡寬幅紙', 'log' => array(
        array('when' => '03-17 10:02', 'who' => 'records', 'text' => '本週第三次，之後紙匣感應器顯示無紙。'),
        array('when' => '03-17 11:40', 'who' => 'systems', 'text' => '滾輪已訂購，3 月 24 日到貨。到貨前請裁成標準寬度。'),
    )),
    array('id' => 'SUP-3313', 'date' => '2555-03-17', 'state' => 'closed', 'team' => 'systems', 'priority' => 'low', 'title' => '與 SUP-3301 重複', 'log' => array(
        array('when' => '03-17 08:51', 'who' => 'cases', 'text' => '今早索引又變慢。'),
        array('when' => '03-17 09:15', 'who' => 'systems', 'text' => '已併入 SUP-3301。'),
    )),
    array('id' => 'SUP-3309', 'date' => '2555-03-14', 'state' => 'open', 'team' => 'facilities', 'priority' => 'normal', 'title' => 'Building 4 三樓沒有冷水', 'log' => array(
        array('when' => '03-14 08:20', 'who' => 'hr', 'text' => '週二停水後，兩個水龍頭出來都是熱水。'),
        array('when' => '03-14 13:10', 'who' => 'facilities', 'text' => '閥件裝反，已約水電工 3 月 24 日處理。'),
    )),
    array('id' => 'SUP-3306', 'date' => '2555-03-13', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '選單裡找不到案件檔案收件', 'log' => array(
        array('when' => '03-13 10:15', 'who' => 'cases', 'text' => '公告說補件只能走案件檔案收件，但選單裡沒有這一項。'),
        array('when' => '03-13 11:02', 'who' => 'systems', 'text' => 'SEC-1188 之後從選單拿掉，頁面還在。改過名，網址仍是舊名「上傳」。Records 用舊書籤開。'),
    )),
    array('id' => 'SUP-3301', 'date' => '2555-03-12', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '週一早上索引搜尋很慢', 'log' => array(
        array('when' => '03-12 08:58', 'who' => 'cases', 'text' => '0900 前每次搜尋需八至九秒。'),
        array('when' => '03-17 09:15', 'who' => 'systems', 'text' => '週末備份逾時，已改至週六。'),
    )),
    array('id' => 'SUP-3297', 'date' => '2555-03-11', 'state' => 'closed', 'team' => 'facilities', 'priority' => 'low', 'title' => '2B 會議室座椅', 'log' => array(
        array('when' => '03-11 09:30', 'who' => 'cases', 'text' => '開會時會慢慢下沉。'),
        array('when' => '03-12 10:00', 'who' => 'facilities', 'text' => '已更換。請不要再把舊的搬回來。'),
    )),
    array('id' => 'SUP-3290', 'date' => '2555-03-07', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '預約行事曆顯示 Tribute 時間', 'log' => array(
        array('when' => '03-07 09:12', 'who' => 'hr', 'text' => '全體會議顯示為 0300。'),
        array('when' => '03-07 16:35', 'who' => 'systems', 'text' => '更新重設了地區設定，已全數修正。'),
    )),
    array('id' => 'SUP-3284', 'date' => '2555-03-05', 'state' => 'closed', 'team' => 'security', 'priority' => 'high', 'title' => 'C 停車場閘門未刷證即開啟', 'log' => array(
        array('when' => '03-05 07:05', 'who' => 'security', 'text' => '任何移動都會開門，包括送貨無人機。'),
        array('when' => '03-05 11:50', 'who' => 'facilities', 'text' => '路面整修後感應器已重新調整角度。'),
    )),
    array('id' => 'SUP-3279', 'date' => '2555-03-03', 'state' => 'closed', 'team' => 'facilities', 'priority' => 'low', 'title' => '四樓咖啡機除垢燈亮', 'log' => array(
        array('when' => '03-03 08:15', 'who' => 'hr', 'text' => '燈從一月亮到現在。'),
        array('when' => '03-04 10:20', 'who' => 'facilities', 'text' => '已除垢。'),
    )),
    array('id' => 'SUP-3271', 'date' => '2555-02-28', 'state' => 'closed', 'team' => 'systems', 'priority' => 'high', 'title' => '收件頁送出後一片空白', 'log' => array(
        array('when' => '02-28 08:36', 'who' => 'records', 'text' => '昨晚更新後，送出掃描檔只看到空白頁。'),
        array('when' => '02-28 10:20', 'who' => 'systems', 'text' => '舊的收件程式是一個 .phar 檔，更新時把網頁伺服器執行 .phar 的設定拿掉了。已改回來。收件程式汰換之前，這項設定不能動。'),
    )),
    array('id' => 'SUP-3266', 'date' => '2555-02-26', 'state' => 'closed', 'team' => 'systems', 'priority' => 'normal', 'title' => '二樓印表機列印過淡', 'log' => array(
        array('when' => '02-26 10:41', 'who' => 'records', 'text' => '所有頁面都印成淺灰色。新同事的登入卡只看得出 B4-4120-，後面八碼看不清楚。'),
        array('when' => '02-27 09:05', 'who' => 'systems', 'text' => '已核准更換新機，三月出貨。登入卡已重印寄出。'),
    )),
    array('id' => 'SUP-3251', 'date' => '2555-02-20', 'state' => 'closed', 'team' => 'security', 'priority' => 'normal', 'title' => '東側樓梯讀卡機', 'log' => array(
        array('when' => '02-20 07:48', 'who' => 'security', 'text' => '同一張證有時通過、有時拒絕。'),
        array('when' => '02-21 15:30', 'who' => 'systems', 'text' => '韌體已更新。'),
    )),
);

// Words for the event codes in data/cases.php.
$EVENTS = array(
    'flagged' => '依 REC-2555-012 標示，詢問轉 Records',
    'reprocessed' => '遷移後重新處理，外部帳號',
    'migrated' => '自舊索引匯入紀錄',
    'indexed' => '索引內容已核對，無變更',
    'opened' => '案件成立',
    'review' => '年度檢視，無變更',
    'phone' => '致電監護人，無人接聽',
    'notice18' => '已寄出被扶養資格屆滿通知',
    'aged' => '被扶養資格屆滿，結案',
    'address_sent' => '已寄出地址查證信',
    'address_new' => '收到新地址，位於其他殖民地',
    'address_ok' => '監護人已確認地址',
    'returned' => '信件退回，查無收件人',
    'relocated' => '檔案移交遷入殖民地，結案',
    'guardian_ask' => '申請變更監護人',
    'guardian_form' => '已寄出監護人變更表',
    'guardian_back' => '收到監護人變更表，待核對',
    'reinstated' => '監護人恢復資格，結案',
    'duplicate' => '與第二區檔案重複，結案',
    'school' => '已確認就學',
    'interpreter' => '下次通話申請口譯',
    'medical' => '醫療卡已換發',
);

// Letters and forms on file: name and text.
$LETTERS = array(
    'attachments' => array('name' => '附件目錄卡', 'text' => <<<'TEXT'
殖民地人口事務處
第四區 案件檔案收件

附件目錄卡　　　　　　表單 R-7

案號：{ref}
姓名：{name}

附件頁數　　{pages}
現存頁數　　{kept}

存放主機　　roster
存放位置　　/var/backups/roster/intake/
線上閱覽　　不提供（SEC-1188）
TEXT),
    'address' => array('name' => '地址查證信', 'text' => <<<'TEXT'
殖民地人口事務處
第四區 案件服務

日期：{date}
案號：{ref}
主旨：地址查證

{name} 之監護人您好：

依本處紀錄，上述被扶養人現居 {colony}。本處依規定須定期確認此地址。

若信封上的地址正確，請於下方回條簽名，並於十四日內寄回。若地址有誤，請將新地址寫於背面。

若未收到回覆，本處將再寄送一次。此期間補助款不受影響。

案件服務，分機 4100
本信件由系統自動產生，未經簽名仍屬有效。
TEXT),
    'review' => array('name' => '年度檢視表', 'text' => <<<'TEXT'
殖民地人口事務處
第四區 Records

年度檢視表　　　　　　表單 R-3

案號：{ref}
姓名：{name}
殖民地：{colony}
日期：{date}

  [x] 身分資料無變更
  [x] 監護人無變更
  [x] 地址已登錄
  [ ] 文件缺漏
  [ ] 轉其他單位

結果：無變更。十二個月後再次檢視。
TEXT),
    'school' => array('name' => '就學證明', 'text' => <<<'TEXT'
就學證明　　　　　　　表單 E-2

茲證明下列學生已註冊 2554/55 學年度。

學生：{name}
案號：{ref}
殖民地：{colony}
收件日期：{date}

前一學年出席情形：正常。

校方用印，免簽名。
TEXT),
    'guardian' => array('name' => '監護人變更表說明信', 'text' => <<<'TEXT'
殖民地人口事務處
第四區 案件服務

日期：{date}
案號：{ref}
主旨：變更監護人

隨信附上被扶養人 {name}（{colony}）之 G-1 表。

表格須由現任監護人與新監護人共同簽名，並檢附雙方身分證件影本。

變更自表格核對完成後次月一日生效，非簽名當日生效，敬請留意。

案件服務，分機 4100
TEXT),
    'notice18' => array('name' => '被扶養資格屆滿通知', 'text' => <<<'TEXT'
殖民地人口事務處
第四區 案件服務

日期：{date}
案號：{ref}
主旨：被扶養資格屆滿

{name} 您好：

您的被扶養資格將於年滿十八歲當日屆滿，案件同日結案，您無須辦理任何手續。

您的醫療卡於屆滿後九十日內仍然有效，請儘早向 {colony} 殖民地行政單位申請個人醫療卡。

案件服務，分機 4100
TEXT),
);

// Letters on file for a single case, newest first: name, date, text, scan.
$CASE_FILES = array(
    'OCPA-R4-11902' => array(
        array('回覆（副本）', '2547-01-09', <<<'TEXT'
殖民地人口事務處
第四區 Records　2547-01-09

受文者：Eridanus II 安置辦事處
主旨：回覆 ERO-47-0021

本案已結案。所詢內容為已知的遷移假影，本處沒有其他資訊可以補充。

Records

副本
TEXT, 'zh-11902-out.webp'),
        array('來函', '2547-01-08', <<<'TEXT'
Eridanus II 安置辦事處
2547-01-06　發文 ERO-47-0021

受文者：OCPA 第四區 Records
主旨：案件 OCPA-R4-11902

代表一位原居民追蹤本案。她每年寫信給貴處，只想領回一張卡片，是孩子那年十一月剛生病時做的。她說從來沒有收到回信。

我們的紀錄和殖民地一起沒了，手上只有結案通知。請告訴我們卡片還在不在，或者該問誰。

V. Dumont

收件 / 2547-01-08 / OCPA 第四區
TEXT, 'zh-11902-in.webp'),
    ),
    'OCPA-R4-11944' => array(
        array('回覆（副本）', '2547-01-15', <<<'TEXT'
殖民地人口事務處
第四區 Records　2547-01-15

受文者：Madrigal 安置辦事處
主旨：回覆 MRO-47-0038

本案已結案。所詢內容為已知的遷移假影，本處沒有其他資訊可以補充。

Records

副本
TEXT, 'zh-11944-out.webp'),
        array('來函', '2547-01-14', <<<'TEXT'
Madrigal 安置辦事處
2547-01-12　發文 MRO-47-0038

受文者：OCPA 第四區 Records
主旨：再次詢問案件 OCPA-R4-11944

家屬上個月又寫信來，問的還是她父親當年的問題：她那年十月才開始不舒服，來家裡看診的是哪一位醫師，那天她畫房子又為什麼用右手。她從小就是左撇子。

殖民地已經不在了，我們無從查起，所以轉給貴處。

J. Brandt

收件 / 2547-01-14 / OCPA 第四區
TEXT, 'zh-11944-in.webp'),
    ),
    'OCPA-R4-11887' => array(
        array('回覆（副本）', '2554-09-30', <<<'TEXT'
殖民地人口事務處
第四區 Records　2554-09-30

受文者：Skopje 安置辦事處
主旨：回覆 SRO-54-1183

名單已核對，411 人無誤。

第 287 號請洽分機 4120。

Records

副本
TEXT, 'zh-11887-out.webp'),
        array('來函', '2554-09-16', <<<'TEXT'
Skopje 安置辦事處
2554-09-12　發文 SRO-54-1183

受文者：OCPA 第四區 Records
主旨：紀念牆姓名核對，第 3 批

附上名單 412 人，請核對拼法，10 月 31 日前回覆。

第 287 號 Dominic Farrow（OCPA-R4-11887）查無家屬。有四位幼兒園同學分別來電，都說要刻 Dom。我們只能刻登記姓名，請確認拼法。

T. Radcliffe

收件 / 2554-09-16 / OCPA 第四區
TEXT, 'zh-11887-in.webp'),
    ),
);

// Left by the previous shift, at the top of the home page.
$HANDOVER = array(
    array('when' => '昨天 16:10', 'text' => 'Clara Nilsen 的監護人變更表收到了，還沒核對。', 'ref' => 'OCPA-R4-17730', 'href' => '?page=search&case=OCPA-R4-17730'),
    array('when' => '22:10', 'text' => '裝卸碼頭攝影機還是沒有畫面，要等新機。保全今晚改用巡的。', 'ref' => 'SUP-3318', 'href' => '?page=notes#SUP-3318'),
    array('when' => '06:30', 'text' => 'Emre Yildiz 的信第二次退回，監護人的電話請白天再打一次。', 'ref' => 'OCPA-R4-17488', 'href' => '?page=search&case=OCPA-R4-17488'),
    array('when' => '07:20', 'text' => 'Records 重發公告，跟去年同一份。11887、11902、11944 的來電轉分機 4120，不用開單。', 'ref' => 'REC-2555-012', 'href' => '?page=notices&n=REC-2555-012'),
);

$ALERTS = array(
    array('icon' => 'megaphone', 'href' => '?page=notices&n=REC-2555-012', 'when' => '今天 07:20', 'title' => '三筆結案案件：詢問一律轉 Records', 'text' => 'REC-2555-012，每年重新發布'),
    array('icon' => 'user-round-pen', 'href' => '?page=search&case=OCPA-R4-17730', 'when' => '昨天 16:10', 'title' => 'Clara Nilsen：收到表格', 'text' => '監護人變更，待核對'),
    array('icon' => 'ticket', 'href' => '?page=notes#SUP-3318', 'when' => '昨天 15:05', 'title' => 'SUP-3318 有新進度', 'text' => '裝卸碼頭攝影機沒有訊號'),
    array('icon' => 'mail-warning', 'href' => '?page=search&case=OCPA-R4-17488', 'when' => '3 月 18 日', 'title' => 'Emre Yildiz：信件退回', 'text' => '第二次退回，請致電監護人'),
    array('icon' => 'megaphone', 'href' => '?page=notices&n=SYS-2555-027', 'when' => '3 月 18 日', 'title' => '週日維護，0200-0400', 'text' => 'ROSTER、Webmail、LEDGER Sync'),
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
    'status_down' => '離線',
    'status_unknown' => '無資料',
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
    'handover_heading' => '值班交接',
    'handover_from' => '夜班值班台 Sorensen，2555-03-20 07:30',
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
    'ping_intro' => 'ROSTER 舊系統遷移時留下的工具。上次安全檢查之後，只接受單純的主機名稱或位址。如果異常請聯絡 Systems。',
    'ping_submit' => 'Ping',
    'ping_invalid' => '主機名稱或 IP 格式不正確。',

    // notes
    'notes_link_welcome' => '新人須知（T. Reyes）',
    'notes_link_todo' => '待辦事項 — Systems',
    'notes_link_accounts' => '帳號輪替狀態（T. Reyes）',
    'notes_reyes_name' => 'T. Reyes',
    'notes_reyes_dept' => 'Systems · ROSTER / LEDGER',
    'notes_not_found' => '找不到檔案。',

    'page_not_found' => '這個網址沒有對應的頁面。',

    // live parts
    'field_name_dept' => '單位',
    'topclock' => '本站時間',
    'nf_all' => '全部',
    'nf_facilities' => '設施',
    'nf_systems' => 'Systems',
    'nf_hr' => '人資',
    'nf_security' => '保全',
    'nf_records' => 'Records',
    'nf_medical' => '醫務室',
    'notice_filter' => '公告來源',
    'pause_motion' => '暫停動態',
    'play_motion' => '播放動態',
    'map_heading' => '各殖民地案件',
    'map_help' => '點選殖民地可列出該地案件。拖曳可旋轉星圖，位置僅為示意。',
    'map_case' => '件',
    'map_cases' => '件',
    'browse' => '依殖民地瀏覽',
    'latency' => '最近三分鐘回應時間',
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
    'scan_result' => '照片有 %d / 96 個區塊損毀，無法還原。卡片文字可讀，出生日期 %s。',
    'sort' => '排序',

    // shell, home, case file, tickets
    'side_label' => '導覽',
    'side_toggle' => '顯示或隱藏側欄',
    'side_cases' => '案件',
    'side_followed' => '追蹤中的案件',
    'side_recent' => '最近查看',
    'side_recent_none' => '尚未查看案件',
    'side_updated' => '有更新',
    'top_search' => '搜尋案件',
    'alerts' => '通知',
    'alerts_read' => '全部標示為已讀',
    'alerts_new' => '則新通知',
    'account' => '帳號',
    'account_name' => '值班台',
    'account_id' => 'duty-terminal-04',
    'account_note' => '共用終端機，以值班台識別證登入並保持登入。',
    'density' => '緊湊列表',
    'good_morning' => '早安',
    'good_afternoon' => '午安',
    'good_evening' => '晚安',
    'weather' => 'Port Calder 4 °C，1700 後有雪',
    'q_index' => '搜尋索引',
    'q_ticket' => '新增工單',
    'q_shuttles' => '接駁車時刻',
    'q_directory' => '分機表',
    'stat_listed' => '公開索引案件',
    'stat_active' => '在案',
    'stat_follow' => '等待回覆',
    'stat_tickets' => '處理中工單',
    'notices_all' => '全部公告',
    'pinned' => '置頂',
    'notice_ref' => '文號',
    'notice_for' => '適用對象',
    'notice_from' => '發布單位',
    'notice_date' => '日期',
    'notice_newer' => '較新',
    'notice_older' => '較舊',
    'notice_foot' => '對本公告有疑問請洽發布單位，勿洽服務台。',
    // home, press
    'nf_press' => '公共事務',
    'hero_label' => '重點報導',
    'slide' => '投影片',
    'slide_of' => '第 %d 張，共 %d 張',
    'previous' => '上一張',
    'next' => '下一張',
    'read_more' => '閱讀全文',
    'news_heading' => '最新消息',
    'leaders_heading' => '區域主管',
    'leader_quote' => '索引裡的每一行，背後都有人在等一封信。我們的工作，是確定信寄出去了，而且寫得沒有錯。',
    'leader_link' => '第一季檢討會議',
    'extension' => '分機 %s',
    'buildings_heading' => '各大樓位置',
    'photo_credit' => '照片：第四區公共事務',
    'photo_enlarge' => '放大照片',
    'foot_label' => '網站導覽',
    'foot_services' => '園區服務',
    'next_shuttles' => '即將發車',
    'today_menu' => '今日餐點',
    'follow' => '追蹤',
    'following' => '追蹤中',
    'copy' => '複製案號',
    'copied' => '已複製',
    'case_details' => '基本資料',
    'colony_gone' => '%d 年起無行政單位',
    'case_desk' => '承辦',
    'case_desk_n' => '案件服務 %d 號櫃台',
    'case_desk_0' => 'Records 結案檔案',
    'case_changed' => '最近變更',
    'case_ext' => '分機',
    'case_history' => '處理歷程',
    'case_history_note' => '2547 年遷移前的歷程未移入。',
    'case_letters' => '信件與表單',
    'case_letters_none' => '本案沒有數位化文件。',
    'ticket_new' => '新增工單',
    'ticket_title' => '主旨',
    'ticket_team' => '單位',
    'ticket_text' => '說明',
    'ticket_send' => '送出',
    'cancel' => '取消',
    'ticket_done' => '已建立工單 %s。',
    'ticket_auto' => '已收到。工單於上班日 0800 至 1700 處理。',
    'ticket_failed' => '工單無法儲存，請檢查欄位後再試一次。',
    'who_you' => '值班台',
    'prio_high' => '高',
    'prio_normal' => '一般',
    'prio_low' => '低',
    'who_dock' => '裝卸碼頭',
    'who_cases' => '案件服務',
    'back_home' => '回到首頁',
    'handover_sign' => '簽收',
    'handover_signed' => '已簽收',
    'search_elsewhere' => '這裡只查案件。其他請看：',
    'case_missing' => '目前索引裡沒有 %s。',
    'notice_missing' => '找不到公告 %s。滿十二個月的公告，各單位未留存者已移除。',
    'past_heading' => '歷年公告',
    'past_note' => '公告滿十二個月後，由發布單位決定是否留存。',
    'case_contact' => '監護人電話',
    'case_contact_text' => '不在線上顯示，請向承辦索取',
    'case_next' => '下一步',
    'case_due' => '期限',
    'next_call' => '白天致電監護人，確認地址',
    'next_reply' => '等候地址回條',
    'next_check' => '核對監護人變更表',
    'next_review' => '年度檢視',
    'shared_notes' => '共用筆記',
);
