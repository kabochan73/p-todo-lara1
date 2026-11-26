# 06. テスト（Testing）

実装したシステムが要件・仕様を満たしているか確認する工程。

| No. | 項目 | 重要度 | 内容 |
|---|---|---|---|
| 89 | 単体テスト | 推奨 | 今回は実施しない。CRUDがシンプルでロジックの大半がController/Policyに閉じているため、Feature Testで代替 |
| 90 | 機能テスト | 必須 | PHPUnitのFeature Testで実施。会員登録・ログイン・ログアウト・Todo CRUD・完了切替・権限チェックを網羅（25件） |
| 91 | 結合テスト | 推奨 | Feature TestがRoute→Middleware→Controller→Model→DB(SQLite)まで通して検証しているため、これで兼ねる |
| 92 | E2Eテスト | 任意 | 実施しない（ブラウザ経由の確認は本番同等のMySQL環境でcurlにより代替済み） |
| 93 | 非機能テスト | 推奨 | ログインのレート制限（5回失敗でロックアウト）をTestで検証。パフォーマンス等は対象外 |
| 94 | 受け入れテスト | 必須 | 要件定義書（02-requirements.md 27番）の受け入れ条件を全てFeature Testで検証済み |

正常系・異常系・境界値のテストは、単体テストや機能テストに含めて実施する。

## テストファイル一覧

| ファイル | 内容 | テスト数 |
|---|---|---|
| tests/Feature/RegistrationTest.php | 会員登録（正常系・異常系） | 5 |
| tests/Feature/LoginTest.php | ログイン（正常系・異常系・レート制限） | 3 |
| tests/Feature/LogoutTest.php | ログアウト | 2 |
| tests/Feature/TodoIndexTest.php | Todo一覧表示・権限 | 3 |
| tests/Feature/TodoStoreTest.php | Todo作成 | 3 |
| tests/Feature/TodoUpdateTest.php | Todo編集・権限 | 3 |
| tests/Feature/TodoDestroyTest.php | Todo削除・権限 | 2 |
| tests/Feature/TodoToggleTest.php | Todo完了切替・権限 | 2 |

合計25テスト・69assertions、すべてPASS。

## ステータス
🟢 完了
