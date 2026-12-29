# CSS Layout and Responsive Design: Online Programs

These programs continue Section 7.11.

### Program 7.4 Loading Sign

**Problem.** Show three dots that become larger one after the other while data are loaded.

```css
.dots { display: flex; justify-content: center; gap: 10px; padding: 15px; }
.dots span { width: 20px; height: 20px; border-radius: 50%; background-color: black;
             animation: grow 0.6s ease-in-out infinite alternate; }
.dots span:nth-child(2) { animation-delay: 0.2s; }
.dots span:nth-child(3) { animation-delay: 0.4s; }
@keyframes grow {
  from { transform: scale(0.4); }
  to   { transform: scale(1); }
}
p { text-align: center; }
@media (prefers-reduced-motion: reduce) {
  .dots span { animation: none; }
}
```

```html
<div class="dots" aria-hidden="true"><span></span><span></span><span></span></div>
<p role="status">Loading</p>
```

**Browser View**

![Three dark dots in a row with different sizes and the word Loading below them](figures/s04.png)

**Explanation.** All dots have the same animation. The second and the third begin later because of `animation-delay`. Users who have asked for reduced motion see three dots without movement and the word *Loading*. `role="status"` allows a screen reader to announce it.

### Program 7.5 The Event Page in Bootstrap

**Problem.** Write the list of campus events with Bootstrap. Use a navigation bar that is folded on a phone, a table and a message.

```html
<nav class="navbar navbar-expand-md bg-dark px-3" data-bs-theme="dark">
  <a class="navbar-brand" href="index.html">Campus Events</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
          data-bs-target="#links" aria-controls="links" aria-expanded="false"
          aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="links">
    <div class="navbar-nav">
      <a class="nav-link" href="index.html">Home</a>
      <a class="nav-link" href="schedule.html">Schedule</a>
      <a class="nav-link" href="register.html">Register</a>
    </div>
  </div>
</nav>
<main class="container my-3">
  <h1>Coming Events</h1>
  <p class="alert alert-warning">Registration for the Coding Contest is closed.</p>
  <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr><th scope="col">Event</th><th scope="col">Date</th><th scope="col">Place</th></tr>
      </thead>
      <tbody>
        <tr><td>Web Design Workshop</td><td>10 February</td><td>Lab 2</td></tr>
        <tr><td>Chess Tournament</td><td>15 February</td><td>Common Room</td></tr>
        <tr><td>Guest Lecture</td><td>20 February</td><td>Seminar Hall</td></tr>
        <tr><td>Annual Day</td><td>5 March</td><td>Main Ground</td></tr>
      </tbody>
    </table>
  </div>
</main>
```

**Browser View** at 800px and at 400px

![A dark navigation bar with links, a yellow message and a striped table of events](figures/s05a.png)

![The same page on a phone: the links are replaced by a button with three lines](figures/s05b.png)

**Explanation.** `navbar-expand-md` shows the links from 768px. Below this width, the button opens them with the script of Bootstrap; the attributes `data-bs-toggle` and `data-bs-target` state what is opened. `table-responsive` allows the table to be scrolled within its box.
