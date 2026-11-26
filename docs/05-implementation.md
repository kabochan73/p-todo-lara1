# 05. 実装（Implementation）

設計した内容をコードに落とし込む工程。

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 80 | タスク分解 | 必須 | 下記タスク管理表に機能ごとに分解済み |
| 81 | 開発環境構築 | 必須 | Docker（PHP8.5-cli + Node, MySQL8.4, Vite）で構築 |
| 82 | Git環境構築 | 必須 | ローカルリポジトリ初期化、機能単位でコミット |
| 83 | DB実装 | 必須 | users（標準）・todos（Migration/Model）、Policyで所有権制御 |
| 84 | バックエンド実装 | 必須 | AuthController・TodoController・Form Request・Policy |
| 85 | フロントエンド実装 | 必須 | Blade + Tailwind CSS、コンポーネント化（layouts/ui） |
| 86 | 機能結合 | 必須 | 会員登録→ログイン→Todo CRUD→完了切替→削除→ログアウトまで実HTTPで通し確認済み |
| 87 | コードレビュー | 必須 | /code-reviewで実施。セッション固定・レート制限の不備を検出 |
| 88 | リファクタリング | 必須 | 上記2件を修正済み（セッション再生成、ログインのレート制限） |

## タスク管理表

| 機能 | タスク | 状態 |
|---|---|---|
| 環境構築 | Laravelプロジェクト作成（composer create-project） | 🟢 完了 |
| 環境構築 | .env設定（DB接続情報、MySQL） | 🟢 完了 |
| 環境構築 | Git初期化・.gitignore確認・最初のコミット | 🟢 完了 |
| 環境構築 | Tailwind CSS導入（Vite設定） | 🟢 完了（Laravel13標準で導入済み、npm install/buildで動作確認） |
| 環境構築 | Viteホットリロード設定（Docker上でvite devサーバーを別サービス化） | 🟢 完了 |
| DB実装 | usersテーブル用Migration作成・編集 | ⚪ 未着手（標準のまま使用） |
| DB実装 | todosテーブル用Migration作成 | 🟢 完了（user_id, title, description, is_completed） |
| DB実装 | Userモデル編集（hasMany Todo） | 🟢 完了 |
| DB実装 | Todoモデル作成（fillable, casts, belongsTo User） | 🟢 完了 |
| 認証機能 | RegisterRequest作成 | 🟢 完了 |
| 認証機能 | LoginRequest作成 | 🟢 完了 |
| 認証機能 | AuthController作成（register/login/logout） | 🟢 完了 |
| 認証機能 | 認証関連ルート定義（routes/web.php） | 🟢 完了 |
| 認証機能 | 会員登録画面（Blade）作成 | 🟢 完了 |
| 認証機能 | ログイン画面（Blade）作成 | 🟢 完了 |
| Todo機能 | TodoRequest作成 | 🟢 完了 |
| Todo機能 | TodoPolicy作成・登録 | 🟢 完了（命名規則による自動検出） |
| Todo機能 | TodoController作成（index/create/store/edit/update/destroy/toggle） | 🟢 完了 |
| Todo機能 | Todo関連ルート定義（auth・ownershipミドルウェア適用） | 🟢 完了 |
| Todo機能 | Todo一覧画面（Blade）作成 | 🟢 完了 |
| Todo機能 | Todo新規作成画面（Blade）作成 | 🟢 完了 |
| Todo機能 | Todo編集画面（Blade）作成 | 🟢 完了 |
| 共通レイアウト | 共通レイアウト（ヘッダー等）作成 | 🟢 完了（components/layouts/app.blade.php） |
| 機能結合 | フロント・バックエンド・DBの通し動作確認 | 🟢 完了 |
| コードレビュー | 可読性・責務分離・重複の確認 | 🟢 完了（/code-review mediumで実施） |
| リファクタリング | 必要に応じて改善 | 🟢 完了（セッション固定・レート制限の不備を修正） |

## ステータス
🟢 完了
