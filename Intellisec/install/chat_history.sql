-- Chat History Table for AI Chatbot
CREATE TABLE IF NOT EXISTS chat_history (
    id SERIAL PRIMARY KEY,
    operator_id INTEGER NOT NULL,
    role VARCHAR(20) NOT NULL CHECK (role IN ('user', 'assistant', 'system')),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_chat_history_operator ON chat_history(operator_id);
CREATE INDEX idx_chat_history_created ON chat_history(created_at DESC);
