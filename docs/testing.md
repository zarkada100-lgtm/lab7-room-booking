# Проверка API

Запустила PHP 8.3.20 из чистого Git-клона. Запросы отправила через curl. Для всех ответов, кроме 204, проверила JSON и заголовок Content-Type. После POST проверила Location, после обновления сверила изменённые поля, после удаления запросила заявку ещё раз.

| Запрос | Ожидала | Получила |
|---|---|---|
| POST /api/users | 201 | 201 |
| POST /api/rooms | 201 | 201 |
| POST /api/bookings | 201 | 201 |
| GET /api/users | 200 | 200 |
| GET /api/users/3 | 200 | 200 |
| PUT /api/users/3 | 200 | 200 |
| PATCH /api/users/3 | 200 | 200 |
| GET /api/rooms | 200 | 200 |
| GET /api/rooms/4 | 200 | 200 |
| PUT /api/rooms/4 | 200 | 200 |
| PATCH /api/rooms/4 | 200 | 200 |
| GET /api/bookings?status=new&room_id=4&q=семинар | 200 | 200 |
| GET /api/bookings/7 | 200 | 200 |
| PUT /api/bookings/7 | 200 | 200 |
| PATCH /api/bookings/7 | 200 | 200 |
| GET /api/rooms/4/bookings | 200 | 200 |
| DELETE /api/rooms/4 | 409 | 409 |
| DELETE /api/users/3 | 409 | 409 |
| POST /api/bookings | 409 | 409 |
| POST /api/users | 400 | 400 |
| GET /api/bookings/999 | 404 | 404 |
| DELETE /api/bookings | 405 | 405 |
| POST /api/bookings | 422 | 422 |
| DELETE /api/bookings/7 | 204 | 204 |
| DELETE /api/rooms/4 | 204 | 204 |
| DELETE /api/users/3 | 204 | 204 |
| GET /api/bookings/7 | 404 | 404 |

Всего 27 запросов. Все коды совпали. Изображения показывают фактический вывод curl.

- [01-post](../images/01-post.png)
- [03-put](../images/03-put.png)
- [02-get](../images/02-get.png)
- [04-patch](../images/04-patch.png)
- [05-conflict](../images/05-conflict.png)
- [06-bad-json](../images/06-bad-json.png)
- [07-404](../images/07-404.png)
- [08-405](../images/08-405.png)
- [09-validation](../images/09-validation.png)
- [10-delete](../images/10-delete.png)
