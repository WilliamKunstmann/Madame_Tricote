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
            co.date_coaching AS date,
            co.heure_debut AS time,
            'coaching' AS forfait,
            'confirmed' AS status,
            r.date_reservation AS created_at
        FROM reservation r
        JOIN client c ON r.id_client = c.id_client
        JOIN coaching co ON r.id_coaching = co.id_coaching
        WHERE r.type_reservation = 'coaching'
        ORDER BY co.date_coaching DESC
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
