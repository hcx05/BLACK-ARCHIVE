# BLACK ARCHIVE

以 Halo 世界觀為背景的資安調查遊戲。你從一個公開的機關網站開始，自己找路往內走，拼出一批案件背後發生的事。

**先別看 `lab/` 裡的檔案**：遊戲是從那裡建置出來的，帳密和劇情文件都在裡面，看了就等於看答案。

## 需要的東西

- 一台跑遊戲的機器：Linux、macOS 或 WSL，裝好 Docker 與 Docker Compose v2。
- 一台攻擊機（例如 Kali）。也可以用同一台。

確認 Docker 可用：

```bash
docker compose version
```

```bash
docker info
```

## 下載

只抓 `game` 這個分支。其他分支有解答：

```bash
git clone --single-branch --branch game https://github.com/hcx05/BLACK-ARCHIVE.git
```

```bash
cd BLACK-ARCHIVE
```

## 開始

第一次要下載和安裝套件，會花幾分鐘。

### 中文版

```bash
docker build -t black-archive-base:latest ./lab/base/
```

```bash
docker compose -f docker-compose.zh.yml up -d --build
```

- 網站：`http://localhost:18080`
- Webmail：`http://localhost:18025`

### 英文版

```bash
./start.sh
```

- 網站：`http://localhost:8080`
- Webmail：`http://localhost:8025`

兩個版本的關卡相同，可以同時跑。從另一台機器連的話，把 `localhost` 換成跑遊戲那台的 IP。對外只有這兩個入口，其餘的要自己找。

## 停止

中文版：

```bash
docker compose -f docker-compose.zh.yml down
```

英文版：

```bash
./stop.sh
```

## 重置

把所有主機恢復成剛開始的樣子。你在網站上留下的標記存在瀏覽器裡，不受影響。

中文版：

```bash
docker compose -f docker-compose.zh.yml up -d --force-recreate
```

英文版：

```bash
docker compose up -d --force-recreate
```

## 注意

這是刻意做成有漏洞的環境。不要放到網際網路或不信任的網路上，也不要把這裡用的手法用在未經授權的系統。
