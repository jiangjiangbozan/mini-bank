FROM php:8.2-cli

# 正确的 Debian trixie 阿里云源（无 trixie-security）
RUN printf "Types: deb\nURIs: https://mirrors.aliyun.com/debian/\nSuites: trixie trixie-updates\nComponents: main contrib non-free non-free-firmware\n" \
    > /etc/apt/sources.list.d/debian.sources

# 安装 SQLite 相关库与 sqlite3 CLI
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    sqlite3 \
    && docker-php-ext-install pdo_sqlite

WORKDIR /app

COPY . /app

EXPOSE 8081

CMD ["php", "-S", "0.0.0.0:8081", "-t", "/app/public"]
