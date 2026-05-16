# 游戏数据接收系统 (Game Data Receiver)

一个现代化的游戏数据接收与管理平台。支持游戏端通过 API 上报数据，后台仪表盘实时查看。
采用 **Vue 3 + Tailwind CSS** 前端和 **PHP (Slim 4)** 后端，完全 Docker 化，全中文界面。

## 🛠 技术栈
- **Frontend**: Vue 3, Vite, Tailwind CSS, Ant Design Vue
- **Backend**: PHP 8.1, Slim 4 Framework, Eloquent ORM, JWT Auth
- **Database**: MySQL 8.0

## 🚀 启动指南 (Docker 推荐)

1. **确保 Docker 已启动**。
2. 在项目根目录执行：
   ```bash
   docker compose up --build
   ```
3. **重要**：首次启动时，后端容器会自动安装 PHP 依赖 (Composer Install)，这可能需要几分钟时间，期间访问 API 可能会报错，请耐心等待。
4. 访问服务：
   - **前端 (Web UI)**: http://localhost:3000
   - **后端 API**: http://localhost:8000

## 📝 使用说明

### 0. 默认测试账号
- **用户名**: `admin`
- **密码**: `123456`
- **注意**: 使用 `docker compose up` 启动会自动创建此账号。

### 1. 注册与登录
- 打开 http://localhost:3000
- 点击 "立即注册" 创建账号。
- 登录后进入仪表盘。

### 2. 获取 API 密钥 (Secret)
- 在仪表盘顶部卡片可以看到你的专属 `API Secret`。
- 这是游戏端上报数据的凭证。

### 3. 上报数据 (游戏端集成)
向后端发送 POST 请求：

- **URL**: `http://localhost:8000/api/receive`
- **Method**: `POST`
- **Headers**:
  - `Content-Type: application/json`
  - `X-Api-Secret: <YOUR_API_SECRET>`
- **Body**:
  ```json
  {
    "score": 1500,
    "level": 5,
    "items": ["sword", "shield"]
  }
  ```

### 4. 数据查看
- 回到仪表盘，点击 "刷新数据" 即可看到刚上报的数据。

---

## 💻 本地部署 (针对 PhpStudy 用户)

如果你不使用 Docker，也可以配合 PhpStudy 使用：

1. **后端部署**:
   - 将 `backend` 目录内的文件复制到 PhpStudy 的 `WWW` 目录下的子文件夹（例如 `game_api`）。
   - 在 `game_api` 目录下运行 `composer install` 安装依赖。
   - 导入 `init.sql` 到你的 MySQL 数据库。
   - 修改 `backend/public/index.php` 或 `.env` 中的数据库配置。
   - 设置网站根目录指向 `backend/public`。

2. **前端部署**:
   - 需安装 Node.js环境。
   - 在 `frontend` 目录运行 `npm install`。
   - 运行 `npm run dev` 启动前端开发服务器。
   - 或运行 `npm run build` 打包，将 `dist` 目录文件放到 Web 服务器根目录。