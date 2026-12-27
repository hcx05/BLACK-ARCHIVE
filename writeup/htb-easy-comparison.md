# BLACK ARCHIVE vs. a typical HTB "Easy" box / BLACK ARCHIVE 與典型 HTB「Easy」靶機的對照

> How the hardened chain (branch `claude/project-thread-a5jq70`, commit `76ca7ac`) maps onto the techniques an HTB-easy-rated box expects, and where it deliberately asks for one step more.
>
> 補強後的攻擊鏈（工作分支 `claude/project-thread-a5jq70`，commit `76ca7ac`）對照 HTB easy 等級靶機預期的技巧，以及它刻意多要求一步的地方。

Each row gives the English note first, then the Traditional-Chinese note.

每列先英文、後繁體中文。

---

## 1. Skill coverage / 技巧涵蓋

| Stage | BLACK ARCHIVE technique | HTB-easy equivalent |
|---|---|---|
| Content discovery | hidden `?page=upload`, `/notes/` & `/uploads/` return 403, ffuf the `page` parameter | gobuster/ffuf for an unlinked dir or vhost — standard easy-box opener |
| Upload bypass | extension **denylist** (not allowlist) + `getimagesize()`; only `.phar` passes, via a `GIF89a` polyglot | classic "upload a web shell" — easy boxes usually block `.php` and expect `.phtml`/`.phar`/`.pht`; here only `.phar` is left open |
| Credential handling | **unsalted MD5** in webmail source → mask attack (`-m 0 -a 3`), with the mask worked out from the public site | offline hash cracking is a textbook easy-box skill; here it needs the investigation half too |
| Lateral creds | per-host passwords, read from a webmail note / DB row, **no reuse** | easy boxes often reuse one password; this removes that shortcut (see §2) |
| SMB | SMB share (SMB1 still enabled), NT hash in DB → crack (`-m 1000`) **or** pass-the-hash | PtH and `smbclient` are standard; offering both paths is slightly above baseline |
| Privesc | sudo rule for `tar` + wildcard → GTFOBins `--checkpoint-action` | sudo-GTFOBins is the single most common easy-box root; `tar` is a canonical entry |

---

## 2. Where it is deliberately harder than baseline / 刻意比基準難的地方

**EN — No single reused password.** The biggest easy-box shortcut is password reuse: crack or find one credential and spray it everywhere. BLACK ARCHIVE gives webmail, SSH and SMB each a **distinct** credential (`B2-4301-70122611` / `Ldgr-Duty#4471` / `microfilm`), and changed the backup account off `backup/backup`. The old all-`admin123` path is now a documented red herring. The player must earn each credential from its own source rather than reuse one.

**ZH — 沒有單一可重用的密碼。** easy box 最大的捷徑就是密碼重用：破解或找到一組密碼後到處噴。BLACK ARCHIVE 讓 webmail、SSH、SMB 各自一組**獨立**憑證（`B2-4301-70122611`／`Ldgr-Duty#4471`／`microfilm`），backup 帳號也從 `backup/backup` 改掉。舊的全部 `admin123` 路線現在是明確的紅鯡魚。玩家必須從各自來源賺到每一組憑證，不能靠重用。

**EN — Hashes, not plaintext.** Secrets are stored the way a real audited system stores them: an unsalted MD5 in the webmail source and an NT hash in the DB row. The player recovers a hash through a legitimate channel, then cracks it offline (or passes it). This is still not online password guessing — brute-forcing a login page is not an intended path on any stage.

**ZH — 存雜湊、不存明文。** 祕密都照一個被稽核過的真實系統會有的方式存：webmail 原始碼裡是無鹽 MD5、DB 那列是 NT hash。玩家先透過合法管道拿到雜湊，再離線破解（或直接 pass-the-hash）。這仍然不是線上猜密碼——對登入頁暴力破解在任何一關都不是預期解。

**EN — The narrow sudo rule that isn't narrow.** Many easy boxes give a world-writable script or a GTFOBins binary with a bare `sudo -l`. Here the rule is scoped to a specific `tar` invocation with fixed-looking paths — it reads as safe. The lesson is that a sudoers `*` matches spaces too, so extra `tar` flags ride in after the source argument. The player has to understand *why* the restriction fails, not just recognise the binary name.

**ZH — 看似很窄、其實不窄的 sudo 規則。** 很多 easy box 直接給一個 world-writable 腳本，或 `sudo -l` 一條裸露的 GTFOBins binary。這裡的規則被限制在一個特定、路徑看起來固定的 `tar` 呼叫——讀起來很安全。重點是 sudoers 的 `*` 連空白都匹配，所以額外的 `tar` 參數能接在來源參數後面跟進去。玩家要搞懂這個限制**為什麼**失效，不是只認得 binary 名字。

**EN — Discovery before exploitation.** The upload page is unlinked and both sensitive directories 403, so the player cannot stumble into the vuln by clicking the nav. They have to do content discovery first, matching the investigation framing of the story.

**ZH — 先列舉、後利用。** 上傳頁沒連結、兩個敏感目錄都 403，玩家不可能靠點導覽列誤打誤撞進漏洞，必須先做內容探索，呼應劇情的「調查」框架。

---

## 3. Overall rating / 整體評級

**EN.** Technique-for-technique this sits at the top of **Easy**, brushing **Easy/Medium**. Every individual step (ffuf, `.phar` upload, hash cracking, PtH, sudo-GTFOBins) is an easy-box staple; the step up is that they are **chained without password reuse**, secrets are **hashed**, and the privesc requires reading *why* a scoped sudo rule is exploitable. There are no CTF-style puzzles (no base64/stego/riddles) — the extra difficulty is realism and the removal of shortcuts, not obscurity.

**ZH.** 逐一技巧來看，落在 **Easy** 的頂端、擦到 **Easy/Medium**。每個單步（ffuf、`.phar` 上傳、雜湊破解、PtH、sudo-GTFOBins）都是 easy box 的常客；拉高的地方在於它們**被串起來且沒有密碼重用**、祕密是**雜湊**、提權需要讀懂一條受限 sudo 規則**為什麼**可利用。沒有 CTF 式謎題（沒有 base64／隱寫／字謎）——多出來的難度來自真實感與移除捷徑，不是晦澀。
