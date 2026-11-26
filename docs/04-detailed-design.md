# 04. 詳細設計・内部設計（Detailed Design）

基本設計で決めた仕様を、技術的にどう実現するのかを決める工程。
Laravelの学習において、特に重要な工程。

## 4-1. アーキテクチャ設計

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 48 | 技術バージョン | 必須 | PHP 8.5系、Laravel 13系、Node.js LTS（Tailwind CSSビルド用Vite） |
| 49 | ディレクトリ構成 | 必須 | Laravel標準のMVC構成（app/Http/Controllers、app/Models、resources/views、routes/web.php）をそのまま使用 |
| 50 | 責務分離 | 必須 | Controller＝リクエスト処理とレスポンス返却のみ／Model(Eloquent)＝データとリレーション定義／View(Blade)＝表示のみ／バリデーションはForm Requestに分離 |
| 51 | ライブラリ選定 | 推奨 | 認証は自前実装のためLaravel標準機能（Hash・Auth・Session）のみ使用、追加パッケージなし。Tailwind CSSはViteプラグイン経由で導入 |
| 52 | コーディング規約 | 推奨 | Laravel公式の命名規則（クラス：PascalCase、メソッド・変数：camelCase、テーブル：snake_case複数形）＋PSR-12準拠 |
| 53 | 環境変数設計 | 推奨 | .envでAPP_NAME／APP_ENV／APP_KEY／APP_DEBUG／APP_URL／DB_CONNECTION等のDB接続情報／SESSION_DRIVER等を管理 |

## 4-2. データベース設計

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 54 | DB選定 | 必須 | MySQL |
| 55 | エンティティ抽出 | 必須 | User（ユーザー）／Todo（タスク） |
| 56 | ER図 | 必須 | User 1 --- N Todo（1人のユーザーが複数のTodoを持つ） |
| 57 | テーブル定義 | 必須 | users＝ユーザー情報を管理／todos＝Todo情報を管理（usersに紐づく） |
| 58 | カラム定義 | 必須 | users：id(PK)／name(varchar)／email(varchar, unique)／password(varchar, ハッシュ化)／created_at／updated_at。todos：id(PK)／user_id(FK→users.id)／title(varchar)／description(text, nullable)／is_completed(boolean, default false)／created_at／updated_at |
| 59 | 主キー設計 | 必須 | id、Laravel標準のbigint自動採番（auto increment） |
| 60 | 外部キー設計 | 必須 | todos.user_id → users.id（onDelete: cascade） |
| 61 | 制約設計 | 必須 | users.email＝UNIQUE・NOT NULL／todos.title＝NOT NULL／todos.user_id＝NOT NULL／todos.is_completed＝DEFAULT false |
| 62 | 正規化 | 推奨 | 第3正規形まで正規化済み（ユーザー情報とTodo情報を分離） |
| 63 | インデックス設計 | 推奨 | todos.user_id にインデックス（外部キーとして自動付与） |
| 64 | 削除方針 | 必須 | 物理削除（論理削除は使用しない、練習用のため） |
| 65 | トランザクション設計 | 推奨 | 単純なCRUD操作のため明示的なトランザクションは基本不要 |
| 66 | 排他制御設計 | 任意 | 実装しない（個人利用前提のため同時更新は想定しない） |

## 4-3. アプリケーション設計

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 67 | ルーティング設計 | 必須 | GET/POST /register、GET/POST /login、POST /logout、GET /todos（一覧）、GET /todos/create、POST /todos、GET /todos/{todo}/edit、PUT /todos/{todo}、DELETE /todos/{todo}、PATCH /todos/{todo}/toggle（完了切替） |
| 68 | Controller設計 | 必須 | AuthController（register・login・logout）／TodoController（index・create・store・edit・update・destroy・toggle） |
| 69 | Model設計 | 必須 | User（hasMany Todo）／Todo（belongsTo User）。$fillableで許可属性を制御、is_completedはboolean cast |
| 70 | バリデーション設計 | 必須 | Form Requestで分離：RegisterRequest（name・email unique・password confirmed min8）／LoginRequest（email・password）／TodoRequest（title必須max255・description任意） |
| 71 | 認証・認可設計 | 推奨 | Laravel標準のAuthファサード＋Sessionガードを使用。authミドルウェアをTodo関連ルートに適用。TodoPolicyで操作権限を判定（他人のTodoは編集・削除不可） |
| 72 | 処理フロー設計 | 必須 | 各機能とも「入力検証→（所有者確認）→処理→一覧へリダイレクト」が基本の流れ |
| 73 | クラス・メソッド設計 | 推奨 | AuthController／TodoController／TodoPolicy／RegisterRequest／LoginRequest／TodoRequest／User／Todo |
| 74 | API設計 | 任意 | 実装しない（Blade中心のため不要） |
| 75 | 例外処理設計 | 必須 | バリデーションエラーはLaravel標準のリダイレクト＋エラーメッセージ機能に任せる。認可エラーは403エラーページ。ログはLaravel標準のログ機能（storage/logs）に任せる |
| 76 | キャッシュ設計 | 任意 | 実装しない |
| 77 | 非同期処理設計 | 任意 | 実装しない |
| 78 | ファイル管理設計 | 任意 | 実装しない |
| 79 | テスト設計 | 必須 | Feature Testで会員登録・ログイン・ログアウト・Todoの作成・一覧表示・編集・削除・完了切替の正常系／異常系を検証（PHPUnit使用） |

## ステータス
🟢 完了
