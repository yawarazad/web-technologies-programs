# Tables, Multimedia and Semantic Elements: Online Programs

These programs continue Section 4.11.

### Program 4.4 Page with Audio and Video

**Problem.** Write a page of a virtual tour with a video and its captions, a recorded welcome, links to download both files, and a text version.

```html
<h1>Virtual Tour</h1>
<video controls width="360" height="200" preload="none" poster="images/laboratory.png">
  <source src="media/tour.webm" type="video/webm">
  <source src="media/tour.mp4" type="video/mp4">
  <track kind="captions" src="media/tour.vtt" srclang="en" label="English">
</video>
<p><a href="media/tour.mp4" download>Download the video</a></p>
<h2>Sound of the Bell</h2>
<audio controls preload="none">
  <source src="media/bell.mp3" type="audio/mpeg">
  <source src="media/bell.ogg" type="audio/ogg">
</audio>
<p><a href="media/bell.mp3" download>Download the sound</a></p>
<details open>
  <summary>The tour as text</summary>
  <p>The video shows the central library and then the computer laboratory.</p>
</details>
```

**Browser View**

![A page with a video player, an audio player and an opened text version of the tour](figures/s04.png)

**Explanation.** The browser takes the first format that it can play. The text version in `details` serves users who can neither see nor hear the video, and those with a slow connection. `preload="none"` avoids loading the files before they are needed.

### Program 4.5 ★ Bar Chart on a Canvas

**Problem.** Draw a bar chart of the number of registrations of four events.

**Method.** The canvas is 400 pixels wide and 220 high. Each registration is drawn 2 pixels high. A bar begins at `y = 190 - height`, because *y* increases downwards.

```html
<h1>Registrations</h1>
<canvas id="chart" width="400" height="220">The table below has the same data.</canvas>
<table>
  <tr><th scope="col">Workshop</th><th scope="col">Chess</th>
    <th scope="col">Lecture</th><th scope="col">Annual Day</th></tr>
  <tr><td>38</td><td>24</td><td>60</td><td>85</td></tr>
</table>

<script>
  const names = ['Workshop', 'Chess', 'Lecture', 'Annual Day'];
  const values = [38, 24, 60, 85];
  const pen = document.getElementById('chart').getContext('2d');
  pen.font = '14px sans-serif';
  pen.textAlign = 'center';
  for (let i = 0; i < values.length; i++) {
    const x = 20 + i * 95;
    const height = values[i] * 2;
    pen.fillStyle = 'gray';
    pen.fillRect(x, 190 - height, 60, height);
    pen.fillStyle = 'black';
    pen.fillText(values[i], x + 30, 185 - height);
    pen.fillText(names[i], x + 30, 208);
  }
</script>
```

**Browser View**

![A bar chart with four grey bars labelled Workshop 38, Chess 24, Lecture 60 and Annual Day 85](figures/s05.png)

**Explanation.** The loop draws one bar, its value above it and its name below it for each event. The table below the chart gives the same data as text, for users who cannot see the canvas. Loops and arrays of JavaScript are explained in Chapters 9 and 10, and a chart library in Section 14.6.
