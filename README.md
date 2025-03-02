### Интеграция с FDoc (подписание документов онлайн)

Основной акцент на модуль <strong>FDoc</strong>, но также есть интеграция для работы с <strong>PDF-файлами</strong>, <strong>Bucket YandexCloud</strong> и <strong>DaData</strong> для получения адреса по кадастровому номеру.  
Frontend в виде <strong>SPA</strong> на <strong>Vue</strong>(Vuex, VueRouter)

####Документирование OpenApi 3 ```/api/doc```

Для тестирования необходимо получить доступ к системе FDoc - ```fdoc.ru```

### Сценарий работы:

1. `/fdoc/create` — страница создание и регистрации пользователя в системе FDoc.
2. `/fdoc/template/create` — страница создание шаблона <strong>PDF</strong> в <strong>WYSIWYG</strong>, с возможностью редактировать местоположение констант, куда будут подставляться данные клиента и пользователя.
3. `/fdoc/contract/create` — страница заполнение данных клиента, создание документа и отправка на подпись. Также можно проверить заполненный PDF.
4. Команда `php bin/console app:set-webhooks-fdoc` — для установки вебхука для FDoc, по которому приходит информация об изменении статуса.
5. После получения статуса «подписан», выполняется скачивание подписанного ZIP-документа, его сохранение в YandexCloud и вывод ссылки для скачивания на странице.

### Установка:

1. В `.env` настроить подключения и заполнить константы для `YANDEX_S3`, `FDOC_URL`, `DA_DATA`.
2. Добавить миграции:
   ``` 
   php bin/console doctrine:migrations:migrate
3. Добавить фикстуры:
   ```
    php bin/console doctrine:fixtures:load --env=dev --group=group_user_admin --append -vvv
    php bin/console doctrine:fixtures:load --env=dev --group=group_fd_contract__status --append -vvv


