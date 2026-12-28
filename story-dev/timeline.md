# BLACK ARCHIVE — 時間線

> 不進玩家發行版。內部開發參考文件。

遊戲「現在」的年份**定死為 2555 年**（星盟戰爭主要戰事 2552 年結束，UNSC 2553 年起進入戰後時期；SPARTAN-II 真正起源要到 2558 年《Hunt the Truth》才首次被公眾挖出——遊戲設定在那之前，玩家挖出的東西仍然是真正意義上「還沒被任何人證實過」的秘密，不要不小心把故事日期挪到 2558 之後）。

- **2510–2511**：Eli Okafor、Talia Wren、Dominic Farrow、Samuel Voight 出生於不同殖民地（Eridanus II / Madrigal / Skopje）。四人在 2517 年徵召時都是 **6 歲左右**（貼近 canon「75 名約六歲兒童」的設定，不要讓任何一個候選人的年齡明顯偏離這個區間）。
- **2511**：Halsey 的 Generation II ORION 提案正式啟動並改名 SPARTAN-II——從一開始核心就是鎖定基因/認知條件符合的殖民地兒童，不是先做成人志願者試驗、後來才轉向兒童。候選人篩選（透過外環殖民地疫苗接種計畫留下的基因紀錄）從此時起持續進行，逐步累積到 150 名候選人（archive `acquisition_directive_excerpt.txt` 提及 "2511 年起使用"）。
- **2516**：Section III 完成一次殖民地叛亂風險推估（archive 文件稱為 "2516 revision"，代表這是對更早期評估的一次修訂，不是初版）——這是對已經在跑的篩選計畫做的一次內部再確認／審查，**不是兒童徵召概念的起點**。
- **2517**：正式 Candidate Acquisition Directive 發出，從累積到的 150 名候選人裡選出 75 名，授權實際帶離行動（archive `acquisition_directive_excerpt.txt`）。同年 Halsey 與 Section III 的書信往來（CAIRN record 103）。候選人被帶走，flash-clone 死亡證明由當地醫師簽發（他們並不知情，只是在結一個看起來正常的案子），ONI 端由 Dr. Castel 事後審核（CAIRN record 102）；至少一筆由 Dr. R. Achebe 審核簽核，見 record 105。
- **2517 之後（訓練期）**：候選人被送往 Reach，交由 Chief Mendez 主持的訓練體系。CPO Kade 是 Mendez 麾下的訓練幹部之一，負責名單裡一小群候選人，不是整個梯隊（CAIRN record 104 回顧視角）。
- **2525：augmentation 階段**（候選人約 14 歲，貼近 canon 時間點）。Eli Okafor augmentation 失敗死亡；Talia Wren、Samuel Voight augmentation 成功並進入現役，分別編號 Spartan-108、Spartan-128（原創編號，避開 Cal-141、Edgar-150 等既有正史角色，見 `characters.md`）；Dominic Farrow 的結果**有爭議**——官方 casualty log 記為「augmentation 失敗、永久殘障、除役」，但 Kade 的備忘錄聲稱他親眼看到 Farrow 死亡，另外還有一份 2525 年的「07-B 低溫恢復艙轉移授權」（CAIRN record 106）記載他當時被判定「臨床上無法存活」而轉入低溫懸置、後續無追蹤記錄。三份來源互相不完全一致，遊戲**刻意不解答**哪一份才是真的。
- **人類—星盟戰爭**：SPARTAN-II 至少從 2547 年起就已經是公開的存在，UNSC 拿他們的戰績做士氣宣傳跟招募素材；2552 年主要戰事結束、2553 年起 UNSC 進入戰後重建期後，這個英雄形象只是變得更普及，不是這時候才第一次公開。起源仍列機密。
- **約 2547（SPINDLE 退役／migration 前後）**：LONGSHORE（真實身分 Nneka Okafor，殖民地 records clerk）在協助處理 SPINDLE 系統退役的資料遷移作業時，意外看到 Eli 的舊 case 被重新索引，且帶有一個不應存在的 `transfer_ref`。她沒有辦法直接存取限閱系統，但利用自己的 records 工作權限，花了數年時間安靜地用同樣的 pattern 交叉搜尋，才逐步找到 Wren、Farrow 的案例（Voight 的案例她並未查到，這也是為什麼 LONGSHORE 一開始只給玩家三個名字，不是四個）。
- **2547-02-11**：SPINDLE 系統正式退役，案件資料遷移至 LEDGER（一般案件）與 CAIRN（機密/歷史資料，此節點實際上是待轉移的 staging mirror，正式除役排程後來沒有真的執行完），Cmdr. Petrov 授權 Disposition Order 2547-014（relay `system_migration_log` / archive CAIRN record 101）。
- **2547-02-11（同一天）**：SPINDLE 除役的標準檔案檢查把 07-B（Farrow）的低溫懸置單位列入「繼續保管或最終處置」審查清單。Cmdr. Petrov 在正式審查觸發前，私自把該案的保管狀態改成「繼續、無需處理」，跳過審查——這是玩家在 Act I/II 看到的 Farrow transfer_ref 異常「在 2547 年被重新處理過」的真正原因，也是 root 文件揭露的具體事件（見 `truth-map.md` 第 9 點）。這個動作本身沒有任何正式授權文書（root 審查表的授權編號空白），但 CAIRN 的系統存取紀錄剛好留下一筆技術性的 audit trail（`cairn_access_log_extract.txt`：`i.petrov CUSTODY_STATUS_SET 07-B`）——這不是一份正式決策紀錄，只是系統照樣記錄了「誰、什麼時候、動了哪個保管狀態欄位」，沒有解釋原因。同一天，records clerk N. Okafor（真實身分 Nneka Okafor，Eli 的母親）在處理同一批 migration 的 Eridanus II／Madrigal 案件重新索引時，意外看到 Eli 的舊 case 也帶有類似的異常 transfer_ref。
- **2547-02-14**：內部提醒禁止將 SPINDLE transfer reference 與現行 dependent status 交叉比對（relay migration log 第三筆）。
- **2555（現在／玩家行動時間點）**：Nneka 花了約 8 年謹慎累積出三個案例、確認系統性 pattern 後，終於透過 LONGSHORE 這個代號聯絡玩家，提供這批看似普通的兒童死亡紀錄，聲稱其中至少幾筆是假的。她沒有提到自己是誰、也沒有提到 Eli 是她兒子。

## 玩家實際會遇到的順序（技術面，非強制線性，但架構上大致如此）
1. FRONTIER：三個名字可直接搜尋，首頁交接只有一行提到三個案號；案件頁的附件缺頁給出進主機的理由；上傳頁不在側欄，由工單 SUP-3306 指出、只有 `.phar` 繞得過副檔名黑名單拿到 webshell；用 webshell 讀出 webmail 原始碼裡的無鹽 MD5 digest，配合從公開網站推出的登入卡格式，破出 webmail 密碼（`sysadmin/B2-4301-70122611`）；webmail 收件匣再洩漏通往 RELAY 的線索（含一個過期/錯誤的帳密紅鯡魚，真正可行的 RELAY SSH 密碼是 SYS-4419 那封信給的 `Ldgr-Duty#4471`——各主機密碼已不再重用，webmail／SSH／SMB 各一組）。
2. RELAY：透過 SSH 或 API exploit 進入，發現 case index 裡「已結案死亡」卻帶有 transfer reference 的紀錄，找到通往 CAIRN 的 sync service 設定檔與 migration log（第一次出現 ONI Section III / Cmdr. Petrov 名字，以及一則跟玩家自己發現互相矛盾的官方稽核結論）。
3. ARCHIVE：透過 relay 洩漏的憑證 pivot 進入，合法密碼取得 records terminal 存取權，讀到 Halsey 書信片段、Medical Annex、Kade 備忘錄、醫療簽署紀錄、低溫轉移授權；Samba share 洩漏 acquisition directive（**SPARTAN-II 首次正式出現，重大世界觀 reveal，但不是最終答案**）與遺留在 backups share 的 casualty log、訓練名冊；root privesc 後讀到的最終文件回答 LONGSHORE 真正委託的具體問題——**誰在 2547 年重新碰過 Farrow 的案件、為什麼**——而不是重述整個 acquisition/掩蓋陰謀，玩家此時應該已經自己從其他文件拼出那部分了。

## 家屬與個人物品（第三十輪）

- **2517-10**：Dr. Petrides 到府看診 Wren（看到的是替代者：無疤、右手）。
- **2517-12-02、12-29**：R. Wren 兩次要求驗屍，回覆 C-1。
- **2518-01-09**：10733、11887、11902、11944 四箱物品同日送達物品保管室，已封箱。
- **2518-01-22 至 2531-08-14**：Ilse Farrow 四封信，第二封起的日期都是 Dominic 的生日。
- **2528／2530／2547**：Madrigal、Eridanus II、Skopje 先後失陷。寄往當地的回信，Wren 從 2530 年、Okafor 從 2531 年起全數退回。
- **2518 至 2546，每年 3 月 2 日**：Nneka Okafor 來信，都是 Eli 的生日。2547 年 2 月她看到 `transfer_ref` 之後不再寫。
- **2538-10-07**：L. Wren 接替過世的父親繼續來信；最後一封 2546-12-03 經 Madrigal 殖民地行政轉來，對應 2547-01-14 J. Brandt 的信。
- **2547-02-06**：D. Halvorsen 搬遷前清點 2 號櫃。

## 審查與第三個座位（第三十八輪）

- **2515-10-02**：Dominic 左前臂縫九針，經手人 M. Tesfaye。
- **2517-12-06 至 12-27**：Skopje 衛生所夜班紀錄。2518-02-05 抄本寄到第四區，後來轉到 Castel 手上。
- **2525-04-30**：強化計畫退料單。懸置單位多一具，復健床位少一張。
- **2529-01**：Spartan-108 申請查閱 Madrigal 罹難者名單，駁回。
- **2531-04-11**：Achebe 最後一次借閱 07-B 強化艙報告。
- **2540-11-02**：Kade 把備忘錄附進訓練檔案。
- **2547-02-10 17:40**：N. Okafor 完成 R-05 批次（含 Skopje 結案案件）。
- **2547-02-10 23:00**：CR-2547-0031 開立，三份通知排定隔天 12:00 寄出。
- **2547-02-11 10:03、10:11、10:19**：Petrov 看 106、看審閱人名單、改狀態；通知撤回。
- **2547-05-21**：SPARTAN 計畫對外公開（官方日期）。
- **2548 至 2554，每年 2 月 11 日**：CR-2547-0031 寄出年度提醒，共 7 次。2554 年那封因信箱停用被退回，RELAY 值班請 CAIRN 關掉排程，所以 2555 年沒有第 8 次。

## 三筆附件（第三十六輪）

- **2517-09**：三筆案件各有一張內部移轉單，編號即 `transfer_ref`。
- **2517-11-24、12-03、12-30**：Wren、Okafor、Farrow 的結案通知。
- **2547-01-07**：Records 規定三筆案件的固定回覆文字。01-09、01-15 用在 Dumont 與 Brandt 的來函上。
- **2547-02-11 08:40**：Records 指示服務台抽出四筆附件（含 Voight 的 10733）。這是把限閱資料移往 CAIRN 的一部分，早於 Petrov 當天 10:03 的動作。
- **2547-02-11**：信差把四件封套送到 CAIRN 庫房前廳（CAIRN 111）。
- **2547-02-19**：信差送回一件。Farrow 那份歸還，對應 Petrov 在審查表背面寫的「歸回原處」。
- **2547 之後每年**：Records 重發同一則公告，現在是 REC-2555-012。

## 第五十六輪補充

- **2517-10**：Wren 開始不舒服。**2517-11**：Okafor 開始生病。兩者都晚於 2517-09 的移轉單。
- **2547-03-04**：稽核收緊 `/etc/ledger/sync.conf`。狀態檢查作業仍把同一組帳密寫在指令上，沒有人注意。
- **2554-09-12 至 09-30**：Skopje 安置辦事處送來紀念牆第 3 批名單 412 人（09-16 收件）。Records 於 09-30 回覆 411 人無誤，第 287 號 Farrow 請洽分機 4120。
