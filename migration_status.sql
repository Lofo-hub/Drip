PRAGMA foreign_keys = OFF;
BEGIN;

CREATE TABLE IF NOT EXISTS order_statuses (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  label TEXT NOT NULL,
  position INTEGER NOT NULL UNIQUE
);

INSERT OR IGNORE INTO order_statuses (code, label, position) VALUES
  ('draft',     'Brouillon', 1),
  ('validated', 'Validée',   2),
  ('delivered', 'Livrée',    3),
  ('cancelled', 'Annulée',   4);

CREATE TABLE orders_new (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL REFERENCES customers(id) ON DELETE RESTRICT,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
  status_id INTEGER NOT NULL REFERENCES order_statuses(id) ON DELETE RESTRICT,
  total NUMERIC NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO orders_new (id, customer_id, user_id, status_id, total, created_at)
SELECT o.id, o.customer_id, o.user_id,
  (SELECT s.id FROM order_statuses s WHERE s.code = CASE o.statut
      WHEN 'en_attente' THEN 'draft'     WHEN 'draft'     THEN 'draft'
      WHEN 'payee'      THEN 'validated' WHEN 'validated' THEN 'validated'
      WHEN 'livree'     THEN 'delivered' WHEN 'delivered' THEN 'delivered'
      WHEN 'annulee'    THEN 'cancelled' WHEN 'cancelled' THEN 'cancelled'
      ELSE 'draft' END),
  o.total, o.created_at
FROM orders o;

DROP TABLE orders;
ALTER TABLE orders_new RENAME TO orders;

CREATE INDEX IF NOT EXISTS idx_orders_customer ON orders(customer_id);
CREATE INDEX IF NOT EXISTS idx_orders_user ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status_id);

COMMIT;
PRAGMA foreign_keys = ON;
PRAGMA foreign_key_check;