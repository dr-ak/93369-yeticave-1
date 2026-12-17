Установка и запуск


Требования

• Git
• Docker и Docker Compose

Шаги установки

1. Клонируйте репозиторий и перейдите в папку проекта:bash
git clone <URL_репозитория>
cd <папка_проекта>
Используйте код с осторожностью.
2. Выдайте права на папку для загрузки изображений (только для Linux):bash
sudo chown -R 82:82 uploads
Используйте код с осторожностью.
3. Соберите и запустите контейнеры:bash
docker compose up -d --build
Используйте код с осторожностью.
4. Установите зависимости PHP:bash
docker compose exec php composer install
Используйте код с осторожностью.
5. Создайте таблицы и наполните базу данных:bash
docker compose exec -T db mysql -uroot -pmy_secret_password < schema.sql
docker compose exec -T db mysql -uroot -pmy_secret_password yeti_cave_db < queries.sql
Используйте код с осторожностью.
6. Откройте проект в браузере:
http://localhost

База данных (MySQL 8.0)

• Хост: db (внутри Docker) / 127.0.0.1 (снаружи)
• Порт: 3306
• База данных: yeti_cave_db
• Пользователь: root
• Пароль: my_secret_password

Остановка

bash
docker compose down
Используйте код с осторожностью.
