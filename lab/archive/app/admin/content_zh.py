# -*- coding: utf-8 -*-
"""中文版內容包（CAIRN Records Terminal）。由 Docker build ARG LANG 在建置時
選擇，admin_panel.py 完全不判斷語言。這裡的關鍵引言盡量沿用
Answer/truth-zh.md 已經確立的譯法，保持全專案用詞一致。"""

RECORDS = [
    (101, "ONI Section III - 處置令 2547-014",
     "//機密 - ONI SECTION III - 限閱//\n"
     "處置令 2547-014\n"
     "FROM: Cmdr. I. Petrov, ONI Section III\n"
     "TO: CAIRN Records Custodian\n"
     "DATE: 2547-02-11\n"
     "RE: SPINDLE 除役 - 紀錄處置\n\n"
     "依據 SPINDLE 除役審查結果，所有早於 2547 年遷移的案件資料重新分類為\n"
     "「限制 - 待處置保留」，等候後續審查。在案被扶養人案件維持留在 LEDGER。\n"
     "所有徵召年代的資料，包括對象轉移紀錄與計畫往來信件，應保留在本節點，\n"
     "等待完整轉移至永久檔案保管單位，期間不得在任何在案 OCPA 案件檔案中\n"
     "引用。\n\n"
     "給保管人的備註：這是一個 staging mirror，不是永久檔案庫。這個節點的\n"
     "完整除役排程訂在轉移完成之後。請不要把這套系統當成正式生產環境。\n\n"
     "本令不授權銷毀資料。僅授權保留。"),

    (102, "替代協議 - 醫療附件",
     "//機密 - ONI SECTION III - 限閱//\n"
     "醫療附件 - 替代協議\n"
     "REVIEWED BY: Dr. M. Castel, ONI Section III 醫療督導\n"
     "RE: 候選人徵召 - 案件結案程序\n\n"
     "  配發          每一筆徵召配一具\n"
     "  規格          全身式，加速培養\n"
     "  樣本來源      疫苗接種計畫，依案件編號\n"
     "  持續時間      有限，無法延長\n"
     "  臨床表現      漸進性器官衰竭，無單一病因\n"
     "  計畫人員      不得到場，不得治療\n"
     "  當地醫師      不在發送名單上\n\n"
     "當地結案後，ONI 檔案審核應確認：\n"
     "  1. 死亡證明經由當地一般管道開立\n"
     "  2. 無人申請驗屍\n"
     "  3. 家屬與殖民地行政單位均無未結詢問\n\n"
     "（後來補上，筆跡不同）\n"
     "我簽了其中三份。我是簽完第三份才要求看規格，不是在簽第一份之前。\n"
     "沒有人攔著我不准問。\n"
     "- M.C."),

    (103, "書信片段 - C. Halsey 致 Section III，2517",
     "//機密 - ONI SECTION III - 限閱//\n"
     "書信片段（復原，殘缺）\n"
     "FROM: Dr. C. Halsey\n"
     "TO: ONI Section III\n"
     "DATE: 2517（確切日期未能復原）\n\n"
     "……你問我能不能接受這件事。我不覺得那是對的問題。對的問題是，殖民地\n"
     "能不能撐到有資格問我任何問題的那一天。我已經在我們談過之後又跑了\n"
     "三次推估，結果沒有改善。\n\n"
     "我不會假裝這是別的什麼。我在請求你們讓我把孩子從他們的人生裡帶走，\n"
     "沒有經過他們同意，也沒有經過他們父母同意。我同時也在告訴你們，我\n"
     "相信這是必要的。這兩件事都是真的，我也不指望我們誰會因此覺得\n"
     "心安。\n\n"
     "依原送候選人名單繼續進行。"),

    (104, "內部備忘錄 - CPO M. Kade 致 Records，2540",
     "//機密 - ONI SECTION III - 限閱//\n"
     "內部備忘錄\n"
     "FROM: CPO M. Kade, UNSC Training Command (Reach)\n"
     "TO: Records\n"
     "DATE: 2540\n\n"
     "這是寫給你的——前提是你真的會讀這份檔案，不是隨手蓋章存檔。\n\n"
     "我是 Chief Mendez 在 Reach 的訓練幹部之一，不是負責整個計畫的人——\n"
     "那從頭到尾都是他的計畫。我自己負責的只是 SPINDLE 名單裡一小群，\n"
     "不是整個梯隊。我帶到的這些，是我親自從頭訓練到底的。有些人我看著\n"
     "他們沒能撐過強化手術。剩下的人，我看著他們變成這個物種真正需要、\n"
     "卻不肯承認自己需要的東西。\n\n"
     "我不知道這樣算不算對。我知道如果重來一次我還是會做同樣的事，我也\n"
     "知道這個念頭比星盟丟到我們身上的任何東西都更讓我害怕。留著這份檔案。\n"
     "不要讓它消失。以後應該要有人能問這個問題，就算我們現在回答不了。\n\n"
     "還有一件事，反正這是要進封存檔案、不是要給人審閱的報告。我還是會\n"
     "想起 07-B。Skopje 來的，我帶過最凶的六歲小孩，第二年就是整個梯隊\n"
     "反應最快的。官方紀錄上那一筆寫的是醫療除役。我當時就在強化艙裡，\n"
     "聽見他們報了時間。那份紀錄不是我寫的。\n\n"
     "- M. Kade, CPO"),

    (105, "醫療證明紀錄片段 - 2517 年結案",
     "//機密 - ONI SECTION III - 限閱//\n"
     "醫療證明紀錄（片段）\n"
     "RE: 替代協議下開立的死亡證明，2517 年批次\n\n"
     "  案件編號          當地簽署醫師                  ONI 檔案審核\n"
     "  OCPA-R4-11902    Dr. H. Idowu（Eridanus II）      M. Castel\n"
     "  OCPA-R4-11944    Dr. A. Petrides（Madrigal）      M. Castel\n"
     "  OCPA-R4-11887    Dr. T. Marlow（Skopje）          M. Castel\n"
     "  OCPA-R4-10733    Dr. H. Idowu（Eridanus II）      R. Achebe\n\n"
     "本批次依殖民地統計：Eridanus II 9，Madrigal 6，Skopje 1，\n"
     "其他 59。合計 75。\n\n"
     "僅存此片段 - 其餘紀錄在 SPINDLE 遷移過程中遺失。"),

    (106, "低溫恢復轉移授權書 - 07-B 對象",
     "//機密 - ONI SECTION III - 限閱//\n"
     "轉移授權書（醫療）\n"
     "RE: 強化後恢復轉移，對象 07-B\n"
     "DATE: 2525（強化週期）\n\n"
     "對象 07-B 獲授權轉入長期低溫恢復艙，等候重新評估。存檔的強化艙報告\n"
     "記載對象於轉移當時臨床上判定「無法存活」；恢復小組選擇直接進入懸置\n"
     "程序，未記錄正式的現場判定結果。\n\n"
     "本授權書不取代或修改任何既有案件結案紀錄，依標準醫療程序另行存檔，\n"
     "適用於懸置待評估案例。\n\n"
     "本檔案庫未能找到任何後續重新評估紀錄。\n\n"
     "[附條，2547-03-04，Vault Custodian]\n"
     "07-B 懸置單位的監測資料改由 CAIRN 每晚備份。還原金鑰放在\n"
     "confidential 分享區，通行碼依保管規定只登記在本檔：\n\n"
     "  VLT-7730-quarry-ember-52"),

    (107, "膠卷清點 - 4 號櫃",
     "//ONI SECTION III - 行政//\n"
     "膠卷清點 - 4 號櫃\n"
     "FROM: Vault Custodian，日班\n"
     "TO: 存檔\n"
     "DATE: 2547-03-02\n"
     "RE: 每季清點\n"
     "\n"
     "  捲號   片數   狀況       標籤\n"
     "  4-01   212    良好       平面圖，地下二層\n"
     "  4-02   212    良好       平面圖，地下二層（副本）\n"
     "  4-03   640    有醋酸味   家具合約，2531-2538\n"
     "  4-04   88     良好       電話簿，2529\n"
     "  4-05   91     良好       電話簿，2530\n"
     "  4-06   -      良好       （空盒）\n"
     "  4-07   310    水漬       餐廳合約，2533\n"
     "\n"
     "數量與上一季相符。4-03 待重新拷貝，日期未定。"),

    (108, "庫房溫濕度紀錄 - 第 11 週",
     "//ONI SECTION III - 行政//\n"
     "庫房溫濕度紀錄 - 第 11 週\n"
     "DATE: 2547-03-16\n"
     "RE: 溫度與相對濕度，每日 0600 與 1800 讀數\n"
     "\n"
     "  日    0600           1800\n"
     "  一    18.1 C  34%    18.2 C  34%\n"
     "  二    18.1 C  34%    18.1 C  35%\n"
     "  三    18.0 C  34%    21.7 C  41%\n"
     "  四    19.2 C  37%    18.3 C  35%\n"
     "  五    18.1 C  34%    18.2 C  34%\n"
     "\n"
     "週三傍晚：燈泡送貨期間庫房門保持開啟，1720 至 1810。\n"
     "週四傍晚讀數恢復至容許範圍，無須後續處理。"),

    (109, "保管人交接清單",
     "//ONI SECTION III - 行政//\n"
     "保管人交接清單\n"
     "FROM: Vault Custodian，日班\n"
     "TO: Vault Custodian，夜班\n"
     "DATE: 2548-01-06\n"
     "\n"
     "  [x] 1 至 9 號櫃上鎖，鑰匙清點（9 把）\n"
     "  [x] 溫濕度警報測試\n"
     "  [x] 1、2 號閱讀機燈已關\n"
     "  [ ] 3 號閱讀機燈已關（開關卡住，請直接拔插頭）\n"
     "  [x] 前廳熱水壺已關\n"
     "  [x] 日誌已簽名\n"
     "\n"
     "備註：6 號櫃上方燈具有嗡嗡聲，已於 2547-12-11 通報設施。"),

    (110, "3 號閱讀機燈泡 - 更換申請",
     "//ONI SECTION III - 行政//\n"
     "請購單 - 3 號閱讀機燈泡\n"
     "FROM: Vault Custodian，夜班\n"
     "TO: Section III Supply\n"
     "DATE: 2549-05-19\n"
     "RE: 微縮膠片閱讀機替換燈泡，第三次申請\n"
     "\n"
     "3 號閱讀機的燈泡會閃。第一次申請被退回，理由是這台閱讀機列為已除役。\n"
     "第二次申請被退回，理由是已除役的設備沒有燈泡。\n"
     "\n"
     "3 號閱讀機是亮的，而且關不掉。請寄一顆燈泡來。\n"
     "\n"
     "SUPPLY：退回。本節點已排定除役，不提供新零件。"),

    (111, "庫房前廳訪客紀錄，2547 年第一季",
     "//ONI SECTION III - 行政//\n"
     "庫房前廳 - 訪客紀錄\n"
     "DATE: 2547 年第一季\n"
     "\n"
     "  01-14   消防檢查員      通過，一支滅火器過期\n"
     "  01-21   滅火器送貨      尺寸不對\n"
     "  02-03   滅火器送貨      尺寸正確\n"
     "  02-19   電梯技師        年度保養，無異常\n"
     "  03-12   燈泡送貨        見溫濕度紀錄\n"
     "  03-28   消防檢查員      第二次檢查，通過\n"
     "\n"
     "本季沒有訪客通過內門。"),
]

# Records released only against the subject's originating case number.
SEALED = {106: "OCPA-R4-11887"}

UI = {
    "lang": "zh-Hant",
    "login_title": "CAIRN Records Terminal",
    "owner": "Office of Naval Intelligence, Section III",
    "classbar": "機密 // ONI SECTION III // 限閱",
    "login_warning": "僅限具保留處置權限者存取。未經授權存取即違反 UNSC 軍事法典第 12 條。",
    "placeholder_user": "帳號",
    "placeholder_pass": "密碼",
    "access_button": "登入",
    "access_denied": "存取遭拒。",
    "dashboard_h1": "保留處置：紀錄索引",
    "crumbs": "目前位置",
    "crumb_index": "保留處置",
    "column_id": "編號",
    "column_title": "紀錄",
    "column_date": "日期",
    "records": "本保留案的紀錄",
    "terminal_status": "終端機狀態",
    "status_hostname": "主機名稱：",
    "status_user": "使用者：",
    "status_role": "角色：",
    "status_role_value": "staging mirror（SPINDLE 遷移後留下，轉移未完成）",
    "status_decommission": "除役狀態：",
    "status_decommission_value": "已排定，尚未完成",
    "record_not_found": "查無此紀錄，或超出範圍。",
    "photo_on_file": "存檔人員照片",
    "sign_out": "登出",
    "filter": "在索引中尋找",
    "no_match": "沒有符合的紀錄。",
    "uptime": "本次連線：",
    "climate": "庫房溫濕度",
    "temperature": "溫度",
    "humidity": "相對濕度",
    "climate_note": "最近三分鐘",
    "access_log": "存取紀錄",
    "log_time": "時間",
    "log_user": "使用者",
    "log_source": "來源",
    "log_action": "動作",
    "log_item": "項目",
    "access_note": "最近 12 筆，時間為 UTC。完整紀錄：/var/log/cairn/access.log",
    "reader": "微縮膠片閱讀機",
    "frame": "片格",
    "positive": "正片",
    "negative": "負片",
    "zoom_in": "放大",
    "zoom_out": "縮小",
    "focus": "對焦",
    "lamp": "燈光",
    "grain_off": "隱藏膠片顆粒",
    "grain_on": "顯示膠片顆粒",
    "prev": "上一份紀錄",
    "next": "下一份紀錄",
    "close": "關閉",
    "sealed": "封存",
    "sealed_heading": "個別保管紀錄，封存中",
    "sealed_rule": "調閱須填寫對象的原始案件編號。不接受代號；本終端機未登記這個代號的姓名與案件編號。",
    "case_number": "原始案件編號（OCPA-R4-）",
    "release_button": "申請調閱",
    "release_format": "這不是案件編號。格式為 OCPA-R4- 加五位數字。",
    "release_denied": "案件編號與對象不符。本次申請已記錄。再次不符將暫停調閱。",
    "release_held": "多次不符，調閱暫停至 {} UTC。",
}
