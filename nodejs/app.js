// app.js
const express = require('express');
const morgan = require('morgan'); // we'll install this in Step 7

const app = express();
const PORT = 3000;

// ------------- MIDDLEWARE -------------
app.use(morgan('dev')); // logs every request in the console

// ------------- ROUTES -------------

// Step 4: first GET route
app.get('/', (req, res) => {
  res.send('Welcome to the Customers API!');
});

// Step 5: static endpoint
app.get('/api/customers', (req, res) => {
  res.send('Customers route is active.');
});

// NOTE: the /api/customers/:id route will be moved to a separate file in Step 8,
// so for now we’ll add it later using an external route module below.

// ------------- IMPORT ROUTES (Step 8) -------------
require('./src/routes/findOneCustomerFromJSONfile')(app);

// ------------- START SERVER -------------
app.listen(PORT, () => {
  console.log(`Server is running on http://localhost:${PORT}`);
});
