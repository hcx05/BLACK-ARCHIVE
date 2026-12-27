# BLACK ARCHIVE — Player Knowledge States

> 不進玩家發行版。內部開發參考文件。

用來檢查「玩家在拿到某份證據之後，應該知道什麼、還不應該知道什麼」，避免某個 host 過早劇透。

實際的開場委託信現在只存在於線上 artifact（本機 `briefing/` 目錄已移除），內容是三個案例（Eli Okafor / Talia Wren / Dominic Farrow），加上明確的三個問題（誰授權轉移、原始紀錄去向、Farrow 案為何三十年後被重開）與收尾句「I don't need a theory. I need the record that made them change his file.」，不含任何登入資訊或下一步提示。遊戲現在時間點定死為 2555 年。

## 開場（拿到 LONGSHORE 的委託後）
知道：一批兒童紀錄、官方顯示已死亡、委託人懷疑造假。SPARTAN-II 本身是公開的戰後英雄象徵，玩家當然聽過這個名字（見開場前的背景介紹）。
不知道：SPINDLE / LEDGER / CAIRN 這些系統名字、ONI 涉入這起案件、Section III 這個內部單位、Halsey 在這裡的角色，以及——最重要的——**這起案件跟 SPARTAN-II 有任何關係**。（ONI 本身是公開存在的 UNSC 情報機構，玩家當然聽過這個名字——不知道的是它跟這起案件有關係。）

## FRONTIER 攻破後
新增知道：
- Okafor/Wren/Farrow 三筆案件卡各自帶有一個其他案件都沒有的欄位：`Internal transfer ref`（`SPINDLE-7-xxxx`）——這是玩家在查委託信給的三個名字時自己第一手看到的異常，不是被工單或郵件告知的。
- Support ticket 提到「SPINDLE」是一個舊系統名稱，並確認這個 transfer ref 欄位是整個索引裡唯一還有值的已結案案件（其他已結案案件全部是空的）。
- 有一個內部系統叫 LEDGER，可能保存更完整的紀錄。
- 一組 webmail 憑證（`sysadmin/B2-4301-70122611`）。密碼不是任何文件直接寫出來的——`accounts.txt` 只說 `sysadmin` 還在用登入卡上的範本預設值。真正拿到密碼的路是：先拿到 webshell，讀出 webmail 原始碼 `/opt/webmail/webmail.py` 裡存的無鹽 MD5 digest，再用從工單、待辦筆記與通訊錄推出的格式做 mask 破解（`hashcat -m 0 -a 3`），得到 `B2-4301-70122611`。各主機密碼不再重用，這組只開 webmail。
- （**拿到 shell 後才讀得到，不在 webroot 底下**）T. Reyes 自己的私人筆記，把整個索引比對過一輪，確認這 3 筆案件的異常是真的、且他自己也注意到了但沒有深究。
- **（推理，非證據）** 「這只是遷移假影」這句官方說法，在好幾個互不相關的來源裡反覆出現，問到的人得到的字句完全一樣，而且兩個殖民地行政單位分別為 Okafor、Wren 的案子反覆詢問過好幾年，每次都被同一套說法打發。玩家此時應該開始懷疑這句話，但手上沒有任何能反駁它的實質證據。
仍不知道：候選人／transfer reference 的意義、ONI 涉入這起案件、Section III 這個內部單位、案件跟 SPARTAN-II 之間有沒有關係、官方說法到底哪裡不對。

## RELAY 攻破後
新增知道：
- relay 的 case index 用完全獨立的資料來源（DB，不是 frontier 的公開搜尋介面）印證了 frontier 案件卡上那個 `transfer_ref` 欄位的確切值——同一個異常，第二個獨立來源確認，不再只是 frontier 單一系統裡看到的東西。
- 這些孩子在系統內被稱為某種「candidate」，且與一般案件分開處理。
- 存在一個叫 CAIRN 的更高機密系統，以及一次由 ONI Section III（Cmdr. Petrov）授權的資料遷移/限閱決定。
- CAIRN Fileshare 的 SMB 憑證——`service_accounts` 表裡這筆現在存的是 **NT hash**（`094a…`）而不是明文，要用 hashcat（`-m 1000`）破出 `microfilm`，或直接拿這個 NT hash pass-the-hash。各主機密碼不再重用，這組跟 webmail／RELAY SSH 都不一樣。CAIRN Records Terminal 的憑證要另外在 relay 檔案系統的 `/etc/ledger/sync.conf` 才找得到，DB 裡不直接給。
- relay 自己的官方稽核紀錄（2540 年）說這些異常「只是批次匯入的假影」——跟玩家自己看到的 transfer_ref 模式矛盾，玩家要自己判斷。
仍不知道：這起案件跟 SPARTAN-II 之間的關聯、flash-clone 機制細節、候選人的最終命運、Halsey 的角色、CAIRN 實際上是什麼樣的系統（現役還是廢棄）。

## ARCHIVE 攻破後（合法帳密 / Samba 取得，未 root）
新增知道：
- SPARTAN-II 正式名稱與 2517 徵召指令的動機（殖民地叛亂風險，不是為了星盟）。
- flash-clone 死亡掩蓋機制，Dr. Castel 的直接涉入，以及第四份證明其實是 Dr. Achebe 簽的（不只她一人涉入）。
- Halsey 與 Section III 之間的書信片段（道德複雜性）。
- CPO Kade 的訓練者視角與情感矛盾，以及他對「07-B」（需要跨文件還原成 Farrow）的親眼見聞，跟官方 casualty log 矛盾。
- 一份低溫恢復艙轉移授權（CAIRN record 106，封存，要先推出 07-B 的原始案件編號才調得到），讓 Farrow 的結局出現第三種可能——玩家此時應該意識到這件事永遠不會有乾淨答案。
- 部分候選人的 augmentation 結果（backups share 的傷亡紀錄，2525 年）。
- CAIRN 這個節點本身的真實身分：2547 SPINDLE decommission 留下的 staging mirror，除役排程沒執行完，不是現役最高機密資料中心——解釋了為什麼資安這麼糟。
仍不知道：LONGSHORE 開場唯一的問題還沒有答案——如果當初誰都沒去動 Farrow 的檔案，會發生什麼事。玩家已經查得到是誰動的，但不知道他在避開什麼（Disposition Order 101 只交代整批資料「保留、限閱、不銷毀」的官方決定，不是這個）。

## ARCHIVE root 之後（讀到 cairn_disposition_review.txt）
新增拿到：一張 07-B 保管狀態審查表（系統開立、小組未召集、授權編號空白、背面兩行手寫：三份都看過，分開歸回原處）。文件不解釋原因，也不寫三份附件的內容。玩家要自己把三份內容找回來放在一起，再對照保存排程、存取紀錄與 101，自己推出 Petrov 跳過審查以及他的動機——這是整個委託真正要找的答案。
文件**不會**重講一次起源、掩蓋手法、訓練與 augmentation 結果——那些玩家應該已經從 Act II/III 的其他文件裡自己拼出來了。Farrow 的結局也**不會**在這裡被解答，三份矛盾來源永遠沒有標準答案。
玩家此時能自己回答 LONGSHORE 開場的那一個問題，並因此知道調查結束了，而不是被文件或系統告知。

## 家屬與個人物品（第三十輪，全部 optional）

- RELAY 階段只看得到「有人一直在問，得到同一句話」，看不出替代或徵召。
- ARCHIVE 的 guest 分享讓玩家先看到物品與信件，再由 102 解釋原因。
- `descriptions_on_file_11944.txt` 含一筆軍醫體檢，因此跟 Spartan 編號比對放在同一個需要密碼的分享。
