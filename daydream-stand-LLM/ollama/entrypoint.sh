#!/bin/bash
set -e

# Запускаем сервер Ollama в фоне
ollama serve &
SERVER_PID=$!

# Ждём, пока сервер поднимется
echo "[ollama] waiting for server..."
for i in $(seq 1 60); do
    if curl -sf http://localhost:11434/api/tags >/dev/null 2>&1; then
        echo "[ollama] server is up"
        break
    fi
    sleep 1
done

# Скачиваем модель, если её нет
MODEL="qwen2.5:0.5b"
if ! ollama list | grep -q "$MODEL"; then
    echo "[ollama] pulling $MODEL ..."
    ollama pull "$MODEL"
else
    echo "[ollama] $MODEL already present"
fi

# Ждём завершения фонового процесса
wait $SERVER_PID
