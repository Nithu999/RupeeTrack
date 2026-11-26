-- ============================================================
-- RupeeTrack - PostgreSQL 18 Initial Schema
-- Run this script after creating an empty database named
-- rupeetrack in pgAdmin 4.
--
-- This script creates tables, constraints, indexes, a trigger
-- to create default categories for new users, and payment
-- method reference data.
--
-- Do not put database passwords in this file.
-- ============================================================

BEGIN;

-- 1. USERS
CREATE TABLE IF NOT EXISTS users (
    user_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_users_full_name_not_blank
        CHECK (LENGTH(BTRIM(full_name)) > 0),
    CONSTRAINT chk_users_email_not_blank
        CHECK (LENGTH(BTRIM(email)) > 0)
);

CREATE UNIQUE INDEX IF NOT EXISTS uq_users_email_lower
    ON users (LOWER(email));

-- 2. CATEGORIES
-- Every category belongs to one user. Default categories are
-- copied for each user when the account is created.
CREATE TABLE IF NOT EXISTS categories (
    category_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id BIGINT NOT NULL,
    category_name VARCHAR(60) NOT NULL,
    is_default BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_categories_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT uq_categories_user_category
        UNIQUE (user_id, category_id),

    CONSTRAINT chk_categories_name_not_blank
        CHECK (LENGTH(BTRIM(category_name)) > 0)
);

CREATE UNIQUE INDEX IF NOT EXISTS uq_categories_user_name_lower
    ON categories (user_id, LOWER(category_name));

-- 3. PAYMENT METHODS
CREATE TABLE IF NOT EXISTS payment_methods (
    payment_method_id SMALLINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    method_name VARCHAR(50) NOT NULL UNIQUE,
    CONSTRAINT chk_payment_method_not_blank
        CHECK (LENGTH(BTRIM(method_name)) > 0)
);

INSERT INTO payment_methods (method_name)
VALUES
    ('Cash'),
    ('Debit Card'),
    ('Credit Card'),
    ('Bank Transfer'),
    ('Digital Wallet')
ON CONFLICT (method_name) DO NOTHING;

-- 4. EXPENSES
CREATE TABLE IF NOT EXISTS expenses (
    expense_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id BIGINT NOT NULL,
    category_id BIGINT NOT NULL,
    payment_method_id SMALLINT NOT NULL,
    amount NUMERIC(12,2) NOT NULL,
    description VARCHAR(500),
    expense_date DATE NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_expenses_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_expenses_user_category
        FOREIGN KEY (user_id, category_id)
        REFERENCES categories(user_id, category_id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_expenses_payment_method
        FOREIGN KEY (payment_method_id)
        REFERENCES payment_methods(payment_method_id)
        ON DELETE RESTRICT,

    CONSTRAINT chk_expenses_amount_positive
        CHECK (amount > 0)
);

CREATE INDEX IF NOT EXISTS idx_expenses_user_date
    ON expenses (user_id, expense_date DESC);

CREATE INDEX IF NOT EXISTS idx_expenses_user_category
    ON expenses (user_id, category_id);

-- 5. BUDGETS
CREATE TABLE IF NOT EXISTS budgets (
    budget_id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id BIGINT NOT NULL,
    category_id BIGINT NOT NULL,
    budget_month DATE NOT NULL,
    budget_amount NUMERIC(12,2) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_budgets_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    CONSTRAINT fk_budgets_user_category
        FOREIGN KEY (user_id, category_id)
        REFERENCES categories(user_id, category_id)
        ON DELETE RESTRICT,

    CONSTRAINT uq_budgets_user_category_month
        UNIQUE (user_id, category_id, budget_month),

    CONSTRAINT chk_budgets_amount_positive
        CHECK (budget_amount > 0),

    CONSTRAINT chk_budgets_month_first_day
        CHECK (EXTRACT(DAY FROM budget_month) = 1)
);

CREATE INDEX IF NOT EXISTS idx_budgets_user_month
    ON budgets (user_id, budget_month);

-- 6. DEFAULT CATEGORIES FOR EACH NEW USER
CREATE OR REPLACE FUNCTION create_default_categories_for_user()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO categories (user_id, category_name, is_default)
    VALUES
        (NEW.user_id, 'Food & Groceries', TRUE),
        (NEW.user_id, 'Transportation', TRUE),
        (NEW.user_id, 'Utilities', TRUE),
        (NEW.user_id, 'Shopping', TRUE),
        (NEW.user_id, 'Healthcare', TRUE),
        (NEW.user_id, 'Education', TRUE),
        (NEW.user_id, 'Entertainment', TRUE),
        (NEW.user_id, 'Subscriptions', TRUE),
        (NEW.user_id, 'Other', TRUE);

    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_create_default_categories ON users;

CREATE TRIGGER trg_create_default_categories
AFTER INSERT ON users
FOR EACH ROW
EXECUTE FUNCTION create_default_categories_for_user();

COMMIT;

-- ============================================================
-- Verification queries (run separately after registering a
-- test user through the application):
--
-- SELECT * FROM users;
-- SELECT * FROM categories ORDER BY user_id, category_id;
-- SELECT * FROM payment_methods ORDER BY payment_method_id;
-- SELECT * FROM expenses ORDER BY expense_date DESC;
-- SELECT * FROM budgets ORDER BY budget_month DESC;
-- ============================================================
