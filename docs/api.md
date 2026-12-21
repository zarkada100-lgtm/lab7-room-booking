# Описание API

Примеры получены на локальном сервере. Номера относятся к записям, созданным при проверке. Для адресов с номером нужен id существующей записи. POST, PUT и PATCH принимают JSON-объект с Content-Type: application/json.

| Метод | Адрес | Назначение | Успех |
|---|---|---|---|
| POST | /api/users | Создать пользователя | 201 |
| POST | /api/rooms | Создать помещение | 201 |
| POST | /api/bookings | Создать заявку | 201 |
| GET | /api/users | Посмотреть список | 200 |
| GET | /api/users/3 | Посмотреть запись | 200 |
| PUT | /api/users/3 | Заменить запись | 200 |
| PATCH | /api/users/3 | Изменить отдельные поля | 200 |
| GET | /api/rooms | Посмотреть список | 200 |
| GET | /api/rooms/4 | Посмотреть запись | 200 |
| PUT | /api/rooms/4 | Заменить запись | 200 |
| PATCH | /api/rooms/4 | Изменить отдельные поля | 200 |
| GET | /api/bookings | Посмотреть список | 200 |
| GET | /api/bookings/7 | Посмотреть запись | 200 |
| PUT | /api/bookings/7 | Заменить запись | 200 |
| PATCH | /api/bookings/7 | Изменить отдельные поля | 200 |
| GET | /api/rooms/4/bookings | Посмотреть заявки помещения | 200 |
| DELETE | /api/bookings/7 | Удалить заявку | 204 |
| DELETE | /api/rooms/4 | Удалить помещение | 204 |
| DELETE | /api/users/3 | Удалить пользователя | 204 |

В списке заявок можно комбинировать status (new, confirmed, cancelled), room_id и q (часть названия без учёта регистра). Параметры необязательны. Для заявки нужны title (3-120 символов), room_id и время starts_at и ends_at в формате YYYY-MM-DDTHH:mm. Для POST статус по умолчанию new. При PUT статус обязателен. Поле user_id может быть null. Для помещения нужно name от 3 символов, description можно опустить. Для пользователя нужны name от 2 символов, email и role (organizer или admin).

POST возвращает Location, DELETE с кодом 204 возвращает пустое тело. При 405 разрешённые методы перечислены в Allow. При ошибке JSON содержит error и, если есть ошибки отдельных полей, errors. Код 409 означает занятое время или попытку удалить помещение либо пользователя, на которого ссылаются заявки.

## POST /api/users

Создать пользователя.

```http
POST /api/users
Content-Type: application/json

{"name":"Мария Кузнецова","email":"maria@example.com","role":"organizer"}
```

Ответ 201.

```
{
  "id": 3,
  "name": "Мария Кузнецова",
  "email": "maria@example.com",
  "role": "organizer"
}
```

Ошибки 400, 422.

## POST /api/rooms

Создать помещение.

```http
POST /api/rooms
Content-Type: application/json

{"name":"Малый зал","description":"12 мест, экран."}
```

Ответ 201.

```
{
  "id": 4,
  "name": "Малый зал",
  "description": "12 мест, экран."
}
```

Ошибки 400, 422.

## POST /api/bookings

Создать заявку.

```http
POST /api/bookings
Content-Type: application/json

{"room_id":4,"user_id":3,"title":"Семинар по PHP","starts_at":"2027-01-12T10:00","ends_at":"2027-01-12T11:00"}
```

Ответ 201.

```
{
  "id": 7,
  "room_id": 4,
  "user_id": 3,
  "title": "Семинар по PHP",
  "starts_at": "2027-01-12T10:00",
  "ends_at": "2027-01-12T11:00",
  "status": "new"
}
```

Ошибки 400, 409, 422.

## GET /api/users

Посмотреть список.

```http
GET /api/users
```

Ответ 200, первый элемент списка.

```
[
  {
    "id": 1,
    "name": "Анна Никитина",
    "email": "anna@example.com",
    "role": "organizer"
  }
]
```


## GET /api/users/3

Посмотреть запись.

```http
GET /api/users/3
```

Ответ 200.

```
{
  "id": 3,
  "name": "Мария Кузнецова",
  "email": "maria@example.com",
  "role": "organizer"
}
```

Ошибки 404.

## PUT /api/users/3

Заменить запись.

```http
PUT /api/users/3
Content-Type: application/json

{"name":"Мария Кузнецова","email":"maria.k@example.com","role":"organizer"}
```

Ответ 200.

```
{
  "id": 3,
  "name": "Мария Кузнецова",
  "email": "maria.k@example.com",
  "role": "organizer"
}
```

Ошибки 400, 404, 422.

## PATCH /api/users/3

Изменить отдельные поля.

```http
PATCH /api/users/3
Content-Type: application/json

{"role":"admin"}
```

Ответ 200.

```
{
  "id": 3,
  "name": "Мария Кузнецова",
  "email": "maria.k@example.com",
  "role": "admin"
}
```

Ошибки 400, 404, 422.

## GET /api/rooms

Посмотреть список.

```http
GET /api/rooms
```

Ответ 200, первый элемент списка.

```
[
  {
    "id": 1,
    "name": "Переговорная 201",
    "description": "8 мест, экран и доска. Второй этаж."
  }
]
```


## GET /api/rooms/4

Посмотреть запись.

```http
GET /api/rooms/4
```

Ответ 200.

```
{
  "id": 4,
  "name": "Малый зал",
  "description": "12 мест, экран."
}
```

Ошибки 404.

## PUT /api/rooms/4

Заменить запись.

```http
PUT /api/rooms/4
Content-Type: application/json

{"name":"Малый зал","description":"14 мест, экран."}
```

Ответ 200.

```
{
  "id": 4,
  "name": "Малый зал",
  "description": "14 мест, экран."
}
```

Ошибки 400, 404, 422.

## PATCH /api/rooms/4

Изменить отдельные поля.

```http
PATCH /api/rooms/4
Content-Type: application/json

{"description":"14 мест, проектор."}
```

Ответ 200.

```
{
  "id": 4,
  "name": "Малый зал",
  "description": "14 мест, проектор."
}
```

Ошибки 400, 404, 422.

## GET /api/bookings

Посмотреть список.

```http
GET /api/bookings?status=new&room_id=4&q=семинар
```

Ответ 200, первый элемент списка.

```
[
  {
    "id": 7,
    "room_id": 4,
    "user_id": 3,
    "title": "Семинар по PHP",
    "starts_at": "2027-01-12T10:00",
    "ends_at": "2027-01-12T11:00",
    "status": "new"
  }
]
```

Ошибки 422.

## GET /api/bookings/7

Посмотреть запись.

```http
GET /api/bookings/7
```

Ответ 200.

```
{
  "id": 7,
  "room_id": 4,
  "user_id": 3,
  "title": "Семинар по PHP",
  "starts_at": "2027-01-12T10:00",
  "ends_at": "2027-01-12T11:00",
  "status": "new"
}
```

Ошибки 404.

## PUT /api/bookings/7

Заменить запись.

```http
PUT /api/bookings/7
Content-Type: application/json

{"room_id":4,"user_id":3,"title":"Семинар по PHP","starts_at":"2027-01-12T10:00","ends_at":"2027-01-12T11:00","status":"confirmed"}
```

Ответ 200.

```
{
  "id": 7,
  "room_id": 4,
  "user_id": 3,
  "title": "Семинар по PHP",
  "starts_at": "2027-01-12T10:00",
  "ends_at": "2027-01-12T11:00",
  "status": "confirmed"
}
```

Ошибки 400, 404, 409, 422.

## PATCH /api/bookings/7

Изменить отдельные поля.

```http
PATCH /api/bookings/7
Content-Type: application/json

{"title":"Семинар по веб-разработке"}
```

Ответ 200.

```
{
  "id": 7,
  "room_id": 4,
  "user_id": 3,
  "title": "Семинар по веб-разработке",
  "starts_at": "2027-01-12T10:00",
  "ends_at": "2027-01-12T11:00",
  "status": "confirmed"
}
```

Ошибки 400, 404, 409, 422.

## GET /api/rooms/4/bookings

Посмотреть заявки помещения.

```http
GET /api/rooms/4/bookings
```

Ответ 200, первый элемент списка.

```
[
  {
    "id": 7,
    "room_id": 4,
    "user_id": 3,
    "title": "Семинар по веб-разработке",
    "starts_at": "2027-01-12T10:00",
    "ends_at": "2027-01-12T11:00",
    "status": "confirmed"
  }
]
```

Ошибки 404.

## DELETE /api/bookings/7

Удалить заявку.

```http
DELETE /api/bookings/7
```

Ответ 204.

```
Пустое тело
```

Ошибки 404.

## DELETE /api/rooms/4

Удалить помещение.

```http
DELETE /api/rooms/4
```

Ответ 204.

```
Пустое тело
```

Ошибки 404, 409.

## DELETE /api/users/3

Удалить пользователя.

```http
DELETE /api/users/3
```

Ответ 204.

```
Пустое тело
```

Ошибки 404, 409.
