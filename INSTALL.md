Установка и запуск


Требования

* Git
* Docker и Docker Compose

Шаги установки

1. Клонируйте репозиторий и перейдите в папку проекта:bash
```bash
git clone git@github.com:dr-ak/93369-yeticave-1.git
cd 93369-yeticave-1
```
2. Выдайте права на папку для загрузки изображений (только для Linux):bash
```bash
sudo chown -R 82:82 uploads
```
3. Соберите и запустите контейнеры:bash
```bash
docker compose up -d --build
```
4. Установите зависимости PHP:bash
```bash
docker compose exec php composer install
```
5. Создайте таблицы и наполните базу данных:bash
```bash
docker compose exec -T db mysql --default-character-set=utf8mb4 -uroot -pmy_secret_password < schema.sql
docker compose exec -T db mysql --default-character-set=utf8mb4 -uroot -pmy_secret_password yeti_cave_db < queries.sql
```
6. Откройте проект в браузере:
```bash
http://localhost
```

База данных (MySQL 8.0)

* Хост: db (внутри Docker) / 127.0.0.1 (снаружи)
* Порт: 3306
* База данных: yeti_cave_db
* Пользователь: root
* Пароль: my_secret_password

Остановка

```bash
docker compose down
```
