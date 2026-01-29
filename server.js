const express = require('express');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

app.use('/api/cours', require('./Routes/Cours'));
app.use('/api/atelier', require('./Routes/Atelier'));

app.listen(3000, () => {
    console.log('API lancée sur http://localhost:3000');
});
