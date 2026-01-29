const mysql = require('mysql2');

const db = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: '', // mets ton mdp si besoin
    database: 'Madame_tricote'
});

module.exports = db;
