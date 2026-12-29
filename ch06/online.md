# Cascading Style Sheets: Online Programs

These programs continue Section 6.13.

### Program 6.4 Styled Login Form

**Problem.** Style a login form as a box in the centre of the page. The boxes must show clearly which control is selected and which value is wrong.

```css
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; background-color: #eee; }
form { width: 300px; margin: 40px auto; padding: 20px; background-color: white;
       border-radius: 8px; box-shadow: 0 2px 8px gray; }
h1 { margin-top: 0; font-size: 22px; text-align: center; }
label { display: block; margin-bottom: 15px; }
input, button { width: 100%; padding: 8px; font: inherit; }
input { margin-top: 4px; border: 1px solid gray; }
input:focus-visible { outline: 3px solid black; }
input:user-invalid { border: 3px dashed black; }
button { border: none; background-color: black; color: white; }
button:hover { background-color: dimgray; }
```

```html
<form action="login.php" method="post">
  <h1>Log In</h1>
  <label>Email <input type="email" name="email" autocomplete="username" required></label>
  <label>Password
    <input type="password" name="pw" autocomplete="current-password" required></label>
  <button>Log in</button>
</form>
```

**Browser View**

![A login form in a white box with a shadow on a light grey page, with two boxes over the full width and a dark button](figures/s04.png)

**Explanation.** `:user-invalid` applies only after the user has changed the control or has tried to send the form, whereas `:invalid` would mark the empty boxes as soon as the page is opened. The wrong value is marked by a thick dashed border and not by colour alone.

### Program 6.5 Profile Card

**Problem.** Display a student's name, course and links as a card with the first letter of the name in a circle.

```css
body { font-family: Arial, sans-serif; }
.card { width: 240px; padding: 20px; border: 1px solid gray; border-radius: 10px;
        box-shadow: 2px 2px 6px gray; text-align: center; }
.letter { width: 70px; height: 70px; margin: 0 auto; border-radius: 50%;
          background-color: black; color: white; font-size: 32px; line-height: 70px; }
.card h2 { margin: 10px 0 0; }
.card a { color: black; margin: 0 8px; }
```

```html
<h1>Student</h1>
<article class="card">
  <div class="letter" aria-hidden="true">N</div>
  <h2>Neha Gupta</h2>
  <p>B.Tech. Information Technology</p>
  <p><a href="projects.html">Projects</a><a href="contact.html">Contact</a></p>
</article>
```

**Browser View**

![A card with the letter N in a dark circle, the name Neha Gupta, the course, and two links](figures/s05.png)

**Explanation.** A square box with `border-radius: 50%` is a circle. The letter is centred horizontally by `text-align` and vertically by a `line-height` equal to the height. The letter is only decoration, so it is hidden from screen readers with `aria-hidden`.
