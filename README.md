# BLACK ARCHIVE

刻意設計的漏洞靶場。所有操作都收在一支 `lab.sh`，在要跑 lab 的那台機器（受害機）、repo 根目錄底下執行。

```bash
git clone https://github.com/hcx05/BLACK-ARCHIVE.git
cd BLACK-ARCHIVE
chmod +x lab.sh
./lab.sh setup      # 第一次：裝 Docker + Compose v2（apt 系統，裝完要重新登入 shell）
```

第一次啟動要抓套件、裝 nginx/php/mariadb/samba，會花幾分鐘。從另一台攻擊機打時，把 `localhost` 換成受害機 IP。

## 英文版

```bash
./lab.sh start      # 建置並啟動（預設就是英文版）
```

FRONTIER 對外開在：

- `http://localhost:8080` — portal
- `http://localhost:8025` — webmail

RELAY 與 ARCHIVE 不映射任何 host port，從外部打不到——要先在 FRONTIER 拿到 shell 再 pivot。

## 中文版

內容（漏洞機制、密碼、案件編號、攻擊鏈）跟英文版完全一樣，只是網站/文件/信件換成中文，用不同 port、可同時跑：

```bash
./lab.sh start zh    # portal 18080 / webmail 18025，與英文版獨立
./lab.sh start both  # 中英文一起跑
```

## 指令

```bash
./lab.sh setup              # 裝 Docker + Compose v2（apt 系統）
./lab.sh start [en|zh|both] # 建置並啟動（預設 en）
./lab.sh stop  [en|zh|both] # 停止
./lab.sh reset [en|zh|both] # 不重建、只把 container 重置成乾淨狀態
./lab.sh status [en|zh]     # 看 container 與對外 port 狀態
./lab.sh logs  [en|zh] [frontier|relay|archive]
./lab.sh help
```

改過程式碼後用 `./lab.sh start` 重新 build；沒改程式碼只想重置用 `./lab.sh reset`。

`start.sh` / `stop.sh` 仍可用，只是轉呼叫 `lab.sh`。

## 免責聲明

**此環境為刻意設計的漏洞靶場，僅供授權安全訓練使用。**

- 不要將此環境暴露到 internet 或不受信任的網路
- 不要對未經授權的系統使用這裡的技巧
- 僅在隔離、受控的環境中使用
