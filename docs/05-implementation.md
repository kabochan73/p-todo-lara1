# 05. 実装（Implementation）

設計した内容をコードに落とし込む工程。

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 80 | タスク分解 | 必須 | （未記入） |
| 81 | 開発環境構築 | 必須 | （未記入） |
| 82 | Git環境構築 | 必須 | （未記入） |
| 83 | DB実装 | 必須 | （未記入） |
| 84 | バックエンド実装 | 必須 | （未記入） |
| 85 | フロントエンド実装 | 必須 | （未記入） |
| 86 | 機能結合 | 必須 | （未記入） |
| 87 | コードレビュー | 必須 | （未記入） |
| 88 | リファクタリング | 必須 | （未記入） |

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
| DB実装 | Userモデル編集（fillable, hasMany Todo） | ⚪ 未着手 |
| DB実装 | Todoモデル作成（fillable, casts, belongsTo User） | ⚪ 未着手 |
| 認証機能 | RegisterRequest作成 | ⚪ 未着手 |
| 認証機能 | LoginRequest作成 | ⚪ 未着手 |
| 認証機能 | AuthController作成（register/login/logout） | ⚪ 未着手 |
| 認証機能 | 認証関連ルート定義（routes/web.php） | ⚪ 未着手 |
| 認証機能 | 会員登録画面（Blade）作成 | ⚪ 未着手 |
| 認証機能 | ログイン画面（Blade）作成 | ⚪ 未着手 |
| Todo機能 | TodoRequest作成 | ⚪ 未着手 |
| Todo機能 | TodoPolicy作成・登録 | ⚪ 未着手 |
| Todo機能 | TodoController作成（index/create/store/edit/update/destroy/toggle） | ⚪ 未着手 |
| Todo機能 | Todo関連ルート定義（auth・ownershipミドルウェア適用） | ⚪ 未着手 |
| Todo機能 | Todo一覧画面（Blade）作成 | ⚪ 未着手 |
| Todo機能 | Todo新規作成画面（Blade）作成 | ⚪ 未着手 |
| Todo機能 | Todo編集画面（Blade）作成 | ⚪ 未着手 |
| 共通レイアウト | 共通レイアウト（ヘッダー等）作成 | ⚪ 未着手 |
| 機能結合 | フロント・バックエンド・DBの通し動作確認 | ⚪ 未着手 |
| コードレビュー | 可読性・責務分離・重複の確認 | ⚪ 未着手 |
| リファクタリング | 必要に応じて改善 | ⚪ 未着手 |

## ステータス
⚪ 未着手
