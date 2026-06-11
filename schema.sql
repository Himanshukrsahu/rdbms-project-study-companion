-- ============================================================
--  Lucifer Coaching – Oracle Database Schema
--  Run this in SQL*Plus:
--    sqlplus your_user/your_pass@XE @schema.sql
-- ============================================================

-- Drop tables if re-running (ignore errors on first run)
-- Drop tables if re-running
BEGIN EXECUTE IMMEDIATE 'DROP TABLE remember_tokens'; EXCEPTION WHEN OTHERS THEN NULL; END;
/
BEGIN EXECUTE IMMEDIATE 'DROP TABLE users'; EXCEPTION WHEN OTHERS THEN NULL; END;
/
BEGIN EXECUTE IMMEDIATE 'DROP SEQUENCE users_seq'; EXCEPTION WHEN OTHERS THEN NULL; END;
/
BEGIN EXECUTE IMMEDIATE 'DROP SEQUENCE tokens_seq'; EXCEPTION WHEN OTHERS THEN NULL; END;
/
-- ── Sequence for auto-increment ID ──────────────────────────
CREATE SEQUENCE users_seq
  START WITH 1
  INCREMENT BY 1
  NOCACHE
  NOCYCLE;

-- ── Users table ─────────────────────────────────────────────
CREATE TABLE users (
  id            NUMBER(10)      NOT NULL,
  first_name    VARCHAR2(60)    NOT NULL,
  last_name     VARCHAR2(60)    NOT NULL,
  email         VARCHAR2(180)   NOT NULL,
  password_hash VARCHAR2(255)   NOT NULL,
  role          VARCHAR2(10)    DEFAULT 'user' NOT NULL,
  is_active     NUMBER(1)       DEFAULT 1 NOT NULL,
  created_at    TIMESTAMP       DEFAULT CURRENT_TIMESTAMP NOT NULL,
  last_login    TIMESTAMP       NULL,
  CONSTRAINT pk_users         PRIMARY KEY (id),
  CONSTRAINT uq_users_email   UNIQUE (email),
  CONSTRAINT ck_users_role    CHECK (role IN ('user', 'admin')),
  CONSTRAINT ck_users_active  CHECK (is_active IN (0, 1))
);

-- ── Trigger to auto-populate ID from sequence ───────────────
CREATE OR REPLACE TRIGGER trg_users_id
  BEFORE INSERT ON users
  FOR EACH ROW
BEGIN
  IF :NEW.id IS NULL THEN
    SELECT users_seq.NEXTVAL INTO :NEW.id FROM DUAL;
  END IF;
END;
/

-- ── Remember-me tokens (optional) ───────────────────────────
CREATE SEQUENCE tokens_seq START WITH 1 INCREMENT BY 1 NOCACHE NOCYCLE;
/

CREATE TABLE remember_tokens (
  id         NUMBER(10)    NOT NULL,
  user_id    NUMBER(10)    NOT NULL,
  token_hash VARCHAR2(255) NOT NULL,
  expires_at TIMESTAMP     NOT NULL,
  CONSTRAINT pk_tokens      PRIMARY KEY (id),
  CONSTRAINT fk_tok_user    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE OR REPLACE TRIGGER trg_tokens_id
  BEFORE INSERT ON remember_tokens
  FOR EACH ROW
BEGIN
  IF :NEW.id IS NULL THEN
    SELECT tokens_seq.NEXTVAL INTO :NEW.id FROM DUAL;
  END IF;
END;
/

COMMIT;

PROMPT   Schema created successfully.