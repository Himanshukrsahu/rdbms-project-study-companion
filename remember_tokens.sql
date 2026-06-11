SET LINESIZE 200
SET PAGESIZE 50
COLUMN id          FORMAT 99
COLUMN user_id     FORMAT A10
COLUMN token_hash  FORMAT A12
COLUMN expires_at  FORMAT A30

SELECT id, user_id, token_hash, expires_at FROM remember_tokens;