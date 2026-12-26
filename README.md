# BLACK ARCHIVE

刻意設計的漏洞靶場。所有操作都收在一支 `lab.sh`，在要跑 lab 的那台機器（受害機）、repo 根目錄底下執行。

```bash
git clone https://github.com/hcx05/BLACK-ARCHIVE.git
cd BLACK-ARCHIVE
chmod +x lab.sh
./lab.sh setup      # 第一次：裝 Docker + Compose v2（apt 系統，裝完要重新登入 shell）
```

第一次啟動要抓套件、裝 nginx/php/mariadb/samba，會花幾分鐘。下面的 `[target_ip]` 指跑 lab 那台受害機的 IP；在同一台上操作時就是 `localhost`。

## 英文版

```bash
./lab.sh start      # 建置並啟動（預設就是英文版）
```

FRONTIER 對外開在：

- `http://[target_ip]:8080` — portal
- `http://[target_ip]:8025` — webmail

RELAY 與 ARCHIVE 不映射任何 host port，從外部打不到——要先在 FRONTIER 拿到 shell 再 pivot。

## 中文版

內容（漏洞機制、密碼、案件編號、攻擊鏈）跟英文版完全一樣，只是網站/文件/信件換成中文。與英文版是各自獨立的 container/network，用不同 port，互不干擾。

只跑中文版：

```bash
./lab.sh start zh
```

- `http://[target_ip]:18080` — portal
- `http://[target_ip]:18025` — webmail

中英文同時跑（兩套一起啟動，各用各的 port）：

```bash
./lab.sh start both
```

## 指令

```bash
./lab.sh setup              # 第一次用：裝 Docker + Compose v2（apt 系統）
./lab.sh start [en|zh|both] # 建置並啟動；改過程式碼後也用這個重新 build
./lab.sh stop  [en|zh|both] # 關掉 lab、釋放 port
./lab.sh reset [en|zh|both] # 沒改程式碼、只想把狀態清乾淨重來；不重建 image，比 start 快
./lab.sh status [en|zh]     # 查三台 container 在不在、對外 port 通不通
./lab.sh logs  [en|zh] [frontier|relay|archive]  # 服務起不來時看日誌除錯
./lab.sh help               # 指令一覽
```

`start.sh` / `stop.sh` 仍可用，只是轉呼叫 `lab.sh`。

## 免責聲明

**此環境為刻意設計的漏洞靶場，僅供授權安全訓練使用。**

- 不要將此環境暴露到 internet 或不受信任的網路
- 不要對未經授權的系統使用這裡的技巧
- 僅在隔離、受控的環境中使用
