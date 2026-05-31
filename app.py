from flask import Flask
import mysql.connector

app = Flask(__name__)

# دالة للاتصال بقاعدة البيانات
def get_db_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",  
        database="bookstore_db"
    )

@app.route('/')
def test_db():
    try:
        conn = get_db_connection()
        if conn.is_connected():
            return "<h1>تم الاتصال بقاعدة البيانات بنجاح! عاش يا بشمهندسة</h1>"
    except Exception as e:
        return f"<h1>في مشكلة في الربط:</h1> <p>{e}</p>"

if __name__ == '__main__':
    app.run(debug=True)