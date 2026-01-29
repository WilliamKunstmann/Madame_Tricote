const express = require('express');
const router = express.Router();
const db = require('../db');

router.get('/reservations', (req, res) => {
    const sql = `
        SELECT 
            r.id_reservation AS id,
            c.prenom,
            c.nom,
            c.email,
            a.date_atelier AS date,
            a.heure_debut AS time,
            'atelier' AS forfait,
            'confirmed' AS status,
            r.date_reservation AS created_at
        FROM reservation r
        JOIN client c ON r.id_client = c.id_client
        JOIN atelier a ON r.id_atelier = a.id_atelier
        WHERE r.type_reservation = 'atelier'
        ORDER BY a.date_atelier DESC
    `;

    db.query(sql, (err, results) => {
        if (err) {
            console.error("ERREUR SQL :", err);
            return res.status(500).json({ success: false, error: err.message });
        }
        res.json({ success: true, reservations: results });
    });
});

module.exports = router;
