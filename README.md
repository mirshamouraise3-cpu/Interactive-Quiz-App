# 🧠 Quiz App

A fully functional web-based Quiz Application built using **PHP**, **MySQL**, **HTML**, **CSS**, and **JavaScript**. This app allows users to take multiple-choice quizzes, get instant results, and review their answers.

---

## 📌 Features

- ✅ Multiple-choice questions with one correct answer
- 📚 Questions and options stored in a MySQL database
- 📊 Real-time score calculation
- 🔄 Dynamic loading of questions and answers
- 💡 Final result page with score display
- 📱 Responsive and mobile-friendly design

---

## 🛠️ Technologies Used

| Layer       | Tools/Technologies                |
|-------------|-----------------------------------|
| Frontend    | HTML5, CSS3, JavaScript           |
| Backend     | PHP (Core PHP)                    |
| Database    | MySQL                             |
| Server      | Apache (via XAMPP / LAMP / WAMP)  |

---

## 🗃️ Database Design

### Database Name: `quiz_app`

#### 📑 Table: `questions`

| Field         | Type       | Description             |
|---------------|------------|-------------------------|
| id            | INT (PK)   | Unique question ID      |
| question_text | TEXT       | The quiz question       |
| correct_option_id | INT    | FK to `options.id`      |

#### 📑 Table: `options`

| Field       | Type       | Description             |
|-------------|------------|-------------------------|
| id          | INT (PK)   | Unique option ID        |
| question_id | INT (FK)   | Links to question       |
| option_text | TEXT       | The option content      |

> Each question has multiple options, and one correct option linked via `correct_option_id`.
