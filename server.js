const express = require("express");
const app = express();

app.get("/", (req, res) => {
    res.send("Hello Heroku!");
});
  
/*
app.get("/", (req, res) => {
  res.redirect("/home");
});
   
*/   
   
// IMPORTANT LINE 👇
app.listen(process.env.PORT || 3000, () => {
  console.log("Server running");
});                