-- =========================================
-- PGroonga Extension
-- =========================================

CREATE EXTENSION IF NOT EXISTS pgroonga;

-- =========================================
-- Table
-- =========================================

CREATE TABLE todos (

    id SERIAL PRIMARY KEY,

    title TEXT NOT NULL,

    description TEXT,

    meta JSONB,

    created_at TIMESTAMP DEFAULT NOW()
);

-- =========================================
-- PGroonga Index
-- =========================================

CREATE INDEX idx_todos_title_pgroonga
ON todos
USING pgroonga(title);

CREATE INDEX idx_todos_description_pgroonga
ON todos
USING pgroonga(description);

-- =========================================
-- JSONB Index
-- =========================================

CREATE INDEX idx_todos_meta
ON todos
USING GIN(meta);

-- =========================================
-- Dummy Data
-- =========================================

INSERT INTO todos
(title, description, meta)
VALUES

(
'PostgreSQL全文検索の調査',
'PGroongaと標準全文検索の性能比較を行う',
'{
  "priority": "high",
  "tags": ["postgres", "search", "db"],
  "assignee": "tanaka",
  "browser": "chrome"
}'
),

(
'Docker環境修正',
'nginxコンテナのポート競合を修正',
'{
  "priority": "middle",
  "tags": ["docker", "infra"],
  "container": "nginx",
  "assignee": "suzuki"
}'
),

(
'iPhone Safari表示崩れ',
'iPhone SafariでCSS Gridが崩れる問題',
'{
  "priority": "high",
  "tags": ["ios", "frontend"],
  "device": "iphone",
  "browser": "safari",
  "os": "ios"
}'
),

(
'React状態管理リファクタ',
'useContextからRedux Toolkitへ移行',
'{
  "priority": "low",
  "tags": ["react", "frontend"],
  "framework": "react",
  "assignee": "yamada"
}'
),

(
'CI/CDパイプライン改善',
'GitHub Actionsで自動デプロイを構築',
'{
  "priority": "high",
  "tags": ["devops", "github"],
  "platform": "github_actions",
  "assignee": "tanaka"
}'
),

(
'APIレスポンス高速化',
'PostgreSQLインデックス最適化を検討',
'{
  "priority": "high",
  "tags": ["backend", "postgres"],
  "database": "postgresql",
  "optimization": true
}'
),

(
'Vue.js画面改修',
'管理画面のテーブルUIを改善',
'{
  "priority": "middle",
  "tags": ["vue", "frontend"],
  "framework": "vue",
  "designer": "kato"
}'
),

(
'セキュリティ監査',
'SQLインジェクション対策レビュー',
'{
  "priority": "high",
  "tags": ["security", "backend"],
  "risk_level": "critical",
  "reviewer": "admin"
}'
),

(
'Redisキャッシュ導入',
'セッション管理をRedis化する',
'{
  "priority": "middle",
  "tags": ["redis", "backend"],
  "cache": true,
  "memory_limit": "2GB"
}'
),

(
'Firebase Push Notification導入',
'モバイル通知機能を実装する',
'{
  "priority": "low",
  "tags": ["mobile", "firebase"],
  "platform": "android",
  "push_enabled": true
}'
);