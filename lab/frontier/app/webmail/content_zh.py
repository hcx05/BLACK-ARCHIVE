"""中文版內容包（ROSTER webmail）。由 Docker build ARG LANG 在建置時選擇，
webmail.py 完全不判斷語言。"""

EMAILS = [
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20 08:02", "unread": True,
     "subject": "裝卸碼頭攝影機：廠商要求提供之影像",
     "body": ("各位同仁：\n"
              "\n"
              "廠商要求提供 9 號攝影機週二 0540 故障前最後一張影像，如附件。\n"
              "\n"
              "同仁無須處理。送貨人員請繼續使用碼頭門邊的對講機，處理進度登錄於\n"
              "SUP-3318。\n"
              "\n"
              "--\n"
              "設施，第四區\n"
              "Building 2 一樓，分機 4400，0600-1800\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。"),
     "files": [{"name": "cam09_0540.webp", "url": "/ui/cam09_0540.webp", "size": "60 KB"}]},
    {"from": "cafeteria@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20 07:41", "unread": True,
     "subject": "員工餐廳：今日 1100 關閉",
     "body": ("早安：\n"
              "\n"
              "提醒您，員工餐廳今日 1100 起關閉，進行排定的深度清潔。\n"
              "\n"
              "  1100 前    每日湯品、冷三明治、咖啡\n"
              "  1100 起    關閉\n"
              "  週五       0630 照常供餐\n"
              "\n"
              "二樓、四樓自動販賣機已於今早補貨。\n"
              "\n"
              "--\n"
              "員工餐廳，Building 2\n"
              "分機 4450\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-19 16:25", "unread": True,
     "subject": "訪客掛繩：請交回藍色掛繩",
     "body": ("各位同仁：\n"
              "\n"
              "藍色訪客掛繩自 3 月 1 日起失效。當初發出 40 條，目前仍有 29 條未交回。\n"
              "\n"
              "2 月曾接待訪客的同仁請代為確認，並於 3 月 31 日前將藍色掛繩交回任一前台。\n"
              "\n"
              "--\n"
              "保全櫃台，第四區\n"
              "Building 2 大廳，分機 4500（24 h）\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "mailroom@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-19 11:08", "unread": True,
     "subject": "無收件人包裹",
     "body": ("今早收到一件包裹，收件人僅寫「Records 那個高個子」。\n"
              "\n"
              "  尺寸    30 x 30 x 10 cm\n"
              "  寄件人  無法辨識\n"
              "  內容物  壁鐘一具（保全已查驗）\n"
              "\n"
              "請於 3 月 28 日（五）前憑識別證至收發室領取，逾期將退回貨運公司。\n"
              "\n"
              "--\n"
              "收發室，Building 2 地下室\n"
              "分機 4440，0700-1500\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-18 15:50",
     "subject": "維護時段：3 月 23 日（日）0200-0400",
     "body": ("各位同仁：\n"
              "\n"
              "例行維護安排如下。\n"
              "\n"
              "  日期    2555 年 3 月 23 日（日）\n"
              "  時間    當地時間 0200-0400\n"
              "  範圍    ROSTER Terminal、Webmail Gateway、LEDGER Sync\n"
              "  影響    短暫中斷，每次最長 20 分鐘\n"
              "\n"
              "請於週六先存檔。若週一終端機未自動重新連線，請先關機再開機，仍無法使用\n"
              "再洽服務台。\n"
              "\n"
              "--\n"
              "Systems，第四區\n"
              "Building 4 地下室。服務台：分機 4301\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "travel@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-17 10:30",
     "subject": "Tribute 訪視：尚有 15 份報支未補件",
     "body": ("各位同仁：\n"
              "\n"
              "Tribute 訪視（3 月 3 日至 7 日）目前收到 19 份報支，其中 4 份文件齊全，\n"
              "15 份缺少收據正本。\n"
              "\n"
              "收據照片不予受理。收據遺失者請使用 T-14 表，並經單位主管簽名。\n"
              "\n"
              "截止時間：3 月 31 日（一）1200。\n"
              "\n"
              "--\n"
              "差旅報支\n"
              "Building 3 二樓，分機 4618，0900-1200\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-17 09:12",
     "subject": "下週二樓新印表機到貨",
     "body": ("二樓印表機的替換機台星期四會到貨。沒錯，就是那台常常缺深色碳粉匣的\n"
              "那台。IT 會負責架設，樓層這邊不用做任何事。")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-15 08:30",
     "subject": "提醒：Q1 費用報告請於週五前送出",
     "body": ("逾期送出的報告會併入下一季批次處理，審核時間也會拉長。如果缺收據，\n"
              "請用標準例外表單，不要因此壓著整份報告不送。")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-13 09:14",
     "subject": "RE: RE: RE: 2B 那張椅子",
     "body": ("您好：\n"
              "\n"
              "週二已更換。今早舊椅子又出現在會議室裡，請搬動的同仁不要再搬了。\n"
              "該椅已報廢，沒有財產編號。\n"
              "\n"
              "謝謝\n"
              "\n"
              "--\n"
              "設施，第四區\n"
              "Building 2 一樓，分機 4400，0600-1800\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。\n"
              "\n"
              "> 2555-03-12，HR 寫道：\n"
              "> 收到，謝謝。我們 1000 在那裡有面談，可以留到那時候嗎？\n"
              ">\n"
              "> > 2555-03-11，設施寫道：\n"
              "> > 2B 那張舊椅子在 Building 2 後面的廢棄物箱裡，請讓它留在那裡。")},
    {"from": "records@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-11 10:20",
     "subject": "物品保管室：四件小東西，請於週五前確認",
     "body": ("各位同仁：\n"
              "\n"
              "Building 3 的物品保管室正在重新粉刷。我們搬動 31 箱已結案案件的個人物品時，\n"
              "發現四件沒有案件編號：\n"
              "\n"
              "  1   船的圖畫，畫在接駁車時刻表背面\n"
              "  1   兒童手錶，已停，錶帶小到這裡沒有人戴得上\n"
              "  1   圖書館的書，應於 2551-10-04 歸還\n"
              "  1   生日卡，全班都簽了名，信封上沒寫給誰\n"
              "\n"
              "如果其中有您承辦案件的東西，請告訴我們是哪一件。\n"
              "\n"
              "提醒：家屬提出申請，物品就會歸還。來信若問起什麼，請填 C-9 表給我們，\n"
              "我們會去找。沒有人問的東西，我們沒辦法找。遷移以前的箱子不在我們這裡。\n"
              "\n"
              "--\n"
              "物品保管室，Records\n"
              "Building 3 一樓，分機 4126，0900-1500\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-10 13:05",
     "subject": "Building 4 消防演習 - 週四 1400",
     "body": ("標準年度演習，這次不測試設備。請到 Building 2 後面的平常集合地點，\n"
              "大約十五分鐘結束。"),
     "files": [{"name": "assembly_points.svg", "url": "/ui/assembly_points.svg", "size": "2 KB"}]},
    {"from": "payroll@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-06 12:00",
     "subject": "2 月薪資單日期錯誤",
     "body": ("各位同仁：\n"
              "\n"
              "2 月薪資單上的日期印為 3 月 7 日，應為 3 月 6 日，原因是系統更新時重設了\n"
              "地區設定。\n"
              "\n"
              "金額、扣款與帳戶資料均正確，不另行補發。\n"
              "\n"
              "--\n"
              "薪資\n"
              "Building 3 二樓，分機 4615，0900-1500\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-02-27 08:45",
     "subject": "綠線接駁車：時刻表",
     "body": ("各位同仁：\n"
              "\n"
              "近期收到多件反映，綠線自 3 號候車區發車晚六分鐘。\n"
              "\n"
              "業者確認延誤係因太空港路平交道所致，平交道改建完成前情況不變。\n"
              "印製的時刻表不會修改。\n"
              "\n"
              "請自行預留六分鐘。\n"
              "\n"
              "--\n"
              "人資，第四區\n"
              "Building 3 二樓，分機 4610\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2554-11-12 14:10",
     "subject": "失物：保管逾九十日物品",
     "body": ("下列物品如無人認領，將於 11 月 30 日處理。\n"
              "\n"
              "  3   黑色雨傘\n"
              "  1   靴子，左腳，43 號\n"
              "  14  觸控筆\n"
              "  1   裱框照片（狗）\n"
              "  2   空便當盒\n"
              "\n"
              "領取時請攜帶識別證並說明物品特徵。\n"
              "\n"
              "--\n"
              "保全櫃台，第四區\n"
              "Building 2 大廳，分機 4500（24 h）")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2553-06-03 09:00",
     "subject": "週五 1100：默哀一分鐘",
     "body": ("第四區將於週五當地時間 1100 與其他區處同步默哀一分鐘，該分鐘內電話\n"
              "會關閉。那天早上想待在別處的同仁，不需要說明理由。")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2551-09-08 10:22",
     "subject": "郵件空間：請協助清理",
     "body": ("各位同仁：\n"
              "\n"
              "郵件閘道空間使用率已達 94%。達到 97% 時將拒收含附件的郵件。\n"
              "\n"
              "請刪除不再需要的郵件，尤其是含圖片者，並清空垃圾桶。十年以上的郵件\n"
              "由 Records 留存，個人信箱內可刪除。\n"
              "\n"
              "--\n"
              "Systems，第四區\n"
              "Building 4 地下室。服務台：分機 4301")},
    {"from": "ops@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2549-04-22 13:37",
     "subject": "碳粉已到貨",
     "body": ("今早收到碳粉兩箱（訂單 49-1172）。\n"
              "\n"
              "已放入二樓文具櫃。鑰匙由設施保管，不再插在櫃門上。領取時請在清單上簽名。\n"
              "\n"
              "--\n"
              "Ops，第四區")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2548-07-15 08:00",
     "subject": "C 停車場路面整修，第一期",
     "body": ("各位同仁：\n"
              "\n"
              "C 停車場路面整修自 7 月 22 日（一）起施工，工期預計兩週。\n"
              "\n"
              "期間持停車證者可使用 A、B 停車場。週一 0600 後仍停放於 C 停車場的車輛\n"
              "將予移置。\n"
              "\n"
              "第二期另行公告。\n"
              "\n"
              "--\n"
              "設施，第四區\n"
              "Building 2 一樓，分機 4400，0600-1800")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-05-21 08:30",
     "subject": "今天 1200：大廳轉播",
     "body": ("各位同仁：\n"
              "\n"
              "UNSC 將於今天中午公開一項計畫的名稱。大廳螢幕會同步轉播，歡迎前往觀看。\n"
              "很多人在新聞畫面上看過那些穿裝甲的人，從今天起可以叫他們 SPARTAN 了。\n"
              "\n"
              "如有訪客問起他們的出身，請依 Records 提供的文字答覆：\n"
              "\n"
              "  他們是志願者。\n"
              "\n"
              "--\n"
              "人資，第四區\n"
              "Building 3 二樓，分機 4610")},
    {"from": "hr@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-19 08:03",
     "subject": "年度強制合規訓練 - 本月底截止",
     "body": ("這是第二次提醒。第四區目前完成率僅 41%。這個課程大約需要 25 分鐘，\n"
              "請透過 HR 入口網站登入，不是 ROSTER——已經有好幾個人為這件事開\n"
              "工單了，ROSTER 從來就沒有這個功能。\n\n"
              "主管：請跟進尚未完成訓練的同仁。")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-18 14:02",
     "subject": "停水通知 - Building 4，週二 0600-0900",
     "body": ("維護人員要更換三樓一個閥件。Building 4（含我們這層的休息室跟兩間\n"
              "廁所）0600 到約 0900 之間會停水。如果需要，Building 2 的設施不受\n"
              "影響，可以過去用。")},
    {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-17 16:40",
     "subject": "B 電梯故障停用",
     "body": ("B 電梯故障，等待缺貨的零件，恢復時間未知。請改用 A 電梯或東側入口\n"
              "樓梯。我們知道這是今年第三次了。")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-16 09:47",
     "subject": "re: 二樓印表機又壞了",
     "body": ("我知道。缺的是深色碳粉匣，不是標準的那種，廠商本地沒現貨，可能要\n"
              "等幾天。這幾天先用休息室旁邊那台。抱歉。")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "k.torres@ocpa.unsc.mil", "date": "2547-02-15 17:52",
     "subject": "你不會相信這個",
     "body": ("又跟主管提了一次 transfer_ref 的事。「已知的遷移假影，不用開工單。」\n"
              "就這樣。\n\n"
              "對了，星期五要不要喝一杯？")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-13 16:20",
     "subject": "RE: RE: SPINDLE 除役 - 最終簽核清單",
     "body": ("Compliance 簽了，Records 也簽了。這件事在我們這邊就算結了——完整\n"
              "清單附在下面存檔。\n\n"
              "> 2547-02-12，S. Andrade（Compliance）寫道：\n"
              "> Compliance 簽核：對除役程序繼續進行沒有異議。徵召年代資料的\n"
              "> 處置由 Cmdr. Petrov 辦公室另外處理，不在 Compliance 的審查\n"
              "> 範圍內。\n"
              ">\n"
              "> > 2547-02-12，N. Okafor（Records，臨時遷移支援）寫道：\n"
              "> > Eridanus II / Madrigal / Skopje 結案案件的批次重新索引，我在\n"
              "> > 2 月 10 日傍晚做完了，隔天已遷移到 LEDGER。\n"
              "> > 有幾筆從 SPINDLE 帶過來的 transfer reference 對不到\n"
              "> > 任何現行紀錄——已經在工單裡標記過，上級說是已知的遷移假影。\n"
              "> > 這裡也記一下，以防之後有人問。\n"
              "> >\n"
              "> > > 2547-02-11，T. Reyes（Systems）寫道：\n"
              "> > > SPINDLE 硬體今天下午正式關機。誰還需要上面的東西，這是\n"
              "> > > 最後機會，我已經寄了三封信提過這件事。\n\n"
              "- T.R.")},
    {"from": "d.okonkwo@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-13 10:12",
     "subject": "re: re: re: 週四午餐訂購",
     "body": ("我跟上次一樣就好。如果又缺貨隨便給我什麼都行，我不挑。中午還是照\n"
              "原本時間，還是因為合規訓練那件事改時間了？")},
    {"from": "records@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-02-11 08:40",
     "subject": "四筆結案附件，今日抽頁",
     "body": ("服務台請於今天中午前，從案件檔案收件抽出下列附件：\n\n"
              "  OCPA-R4-10733   全部\n"
              "  OCPA-R4-11887   第 2、3 頁\n"
              "  OCPA-R4-11902   第 2、3 頁\n"
              "  OCPA-R4-11944   第 2、3 頁\n\n"
              "裝入封套，交收發室，會有人來取。移送單位欄請留白。\n\n"
              "10733 不在公開索引上，收件處的目錄也一併刪除。這四筆的案件資料今天起\n"
              "改由 LEDGER 保存，要查只能從 LEDGER gateway 進去查。\n\n"
              "有人問起，照 1 月 7 日的文字回覆。\n\n"
              "Records, OCPA 第四區")},
    {"from": "records@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-02-10 08:15",
     "subject": "新案件經辦人上線流程",
     "body": ("請協助新任案件經辦人開通終端機權限。\n"
              "預設臨時密碼：Roster2024!\n\n"
              "另外——提醒樓層同仁：被扶養人狀態索引裡仍有一些舊 SPINDLE 遷移\n"
              "留下的參照編號殘留。如果一筆已結案的案件引用的 transfer\n"
              "reference 對不到現行系統裡的任何東西，這是正常現象。那是一個\n"
              "已除役的系統，不是在調查中的案子。請不要再為這件事開工單。")},
    {"from": "systems@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-08 07:55",
     "subject": "排定修補時段 - 今晚終端機將重啟",
     "body": ("ROSTER 跟 Webmail 今晚 0100-0200 之間會自動重啟，進行例行安全性\n"
              "修補。請在下班前存檔。如果今晚沒有登入使用，不需要採取任何動作。")},
    {"from": "ops@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-02-05 21:33",
     "subject": "LEDGER sandbox 重新整理",
     "body": ("LEDGER 上的 sandbox 實例週末已經遷移完成。\n"
              "Host: relay.internal\nUser: root\nPass: S3cretDB!2024\n"
              "這是 sandbox 複本，不是案件索引的正式複本。不要把任何面向生產\n"
              "環境的東西指向這裡。")},
    {"from": "ops@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-02-03 13:20",
     "subject": "辦公用品申請 - 碳粉跟訂書針缺貨",
     "body": ("標準碳粉匣跟盒裝訂書針目前缺貨，至少要等到 20 號以後。用品櫃剩下\n"
              "的請節省使用。請不要重複送申請單，這不會讓廠商出貨變快。")},
    {"from": "security@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2547-01-30 09:00",
     "subject": "Building 4 門禁卡 - 臨時承包商權限暫停",
     "body": ("Building 4 的承包商門禁卡權限暫停，等候年度存取審查完成。一般員工\n"
              "門禁卡不受影響。期間需要進樓層的承包商請由專人陪同，並在前台\n"
              "櫃台登記。")},
    {"from": "t.reyes@ocpa.unsc.mil", "to": "duty.admin@ocpa.unsc.mil", "date": "2547-01-28 11:04",
     "subject": "LEDGER 終端機存取（舊帳密，已停用？）",
     "body": ("值班的人請注意——我還看到一份舊筆記在流傳，提到 LEDGER gateway 上\n"
              "有個 'svc-relay' 帳號。我認為這個帳號已經不存在了，或者從來沒有\n"
              "正確建立過。不要再去找 svc-relay / R3lay!Access9，那不是真的。\n\n"
              "另外：SYS-4419 把 gateway 的 SSH 認證跟 ROSTER 拆開之後，終端機/webmail\n"
              "的密碼在 gateway 上已經完全不能用了。那邊共用的值班登入（帳號一樣是\n"
              "sysadmin）被重設成一組暫時密碼：Ldgr-Duty#4471。登進去之後記得改掉。\n"
              "反正不會有人改。\n"
              "Host: relay.internal, port 22。")},
    {"from": "records@ocpa.unsc.mil", "to": "sysadmin@ocpa.unsc.mil", "date": "2547-01-07 16:30",
     "subject": "結案案件詢問：固定回覆文字",
     "body": ("服務台請轉知各櫃台。\n\n"
              "即日起，凡詢問下列案件，不論對方問什麼、不論來自家屬、殖民地行政單位\n"
              "或本處同仁，一律使用以下文字，不要改寫：\n\n"
              "  本案已結案。所詢內容為已知的遷移假影，本處沒有其他資訊可以補充。\n\n"
              "  OCPA-R4-11887\n"
              "  OCPA-R4-11902\n"
              "  OCPA-R4-11944\n\n"
              "Records, OCPA 第四區")},
]

# Arrives while the inbox is open (see mail.js).
LATE_MAIL = {"from": "facilities@ocpa.unsc.mil", "to": "all-staff@ocpa.unsc.mil", "date": "2555-03-20", "unread": True,
             "subject": "3 號候車區貨運滑橇",
     "body": ("各位同仁：\n"
              "\n"
              "3 號候車區停放一台貨運滑橇，編號 R4-0772，影響綠線進站。\n"
              "\n"
              "請駕駛儘速移置。在此之前綠線改由 4 號候車區發車。\n"
              "\n"
              "--\n"
              "設施，第四區\n"
              "Building 2 一樓，分機 4400，0600-1800\n"
              "\n"
              "本郵件僅供 OCPA 第四區同仁閱讀。若誤收本郵件，請刪除並通知寄件者。\n"
              "案件資料請勿轉發至網外。")}

UI = {
    "lang": "zh-Hant",
    "page_title": "OCPA Webmail",
    "banner": "OCPA 第四區內部郵件，請勿轉發至網外。",
    "brand": "OCPA Mail",
    "folder_inbox": "收件匣",
    "folder_sent": "寄件備份",
    "folder_drafts": "草稿",
    "folder_trash": "垃圾桶",
    "login_title": "OCPA 第四區 Webmail",
    "placeholder_user": "帳號",
    "placeholder_pass": "密碼",
    "login_button": "登入",
    "label_from": "寄件者",
    "label_to": "收件者",
    "label_date": "日期",
    "invalid_creds": "帳密錯誤，帳號：",
    "folders": "資料夾",
    "messages": "郵件",
    "filter": "搜尋郵件",
    "empty_folder": "這個資料夾沒有郵件。",
    "no_match": "沒有符合的郵件。",
    "sign_out": "登出",
    "print": "列印",
    "previous": "上一封",
    "next": "下一封",
    "back_to_list": "返回列表",
    "compose": "寫信",
    "reply": "回覆",
    "star": "加星號",
    "delete": "刪除",
    "restore": "移回收件匣",
    "subject": "主旨",
    "message": "內文",
    "send": "寄出",
    "save_draft": "存成草稿",
    "edit": "編輯",
    "close": "關閉",
    "folder_starred": "已加星號",
    "new_mail": "新郵件，寄件者",
    "saved": "草稿已儲存。",
    "sent": "已寄出。",
    "deleted": "已移到垃圾桶。",
    "quote": "%d，%s 寫道：",
    "no_subject": "（無主旨）",
    "bounce_subject": "未送達：%s",
    "bounce_body": "你寄給 %s 的郵件未送達。\n\n%s\n\n這是自動回覆，這個地址沒有人看。",
    "expired": "閒置超過 20 分鐘，系統已將你登出。",
    "gateway_down": "郵件閘道沒有回應，郵件尚未寄出。",
    "bad_address": "請檢查收件者地址，郵件尚未寄出。",
    "failed": "伺服器未接受這項操作，請再試一次。",
    "labels": "標籤",
    "l_facilities": "設施",
    "l_systems": "系統",
    "l_hr": "人資",
    "l_security": "保全",
    "l_records": "紀錄",
    "storage": "已使用 3.4 / 4 GB",
    "account_kind": "共用值班帳號",
    "pick": "請選擇郵件",
}
