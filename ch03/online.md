# Introduction to HTML: Online Programs

These programs continue Section 3.13.

### Program 3.4 Images as Links

**Problem.** Show three places of the campus as small images. Each image leads to its page.

```html
<h1>Places on the Campus</h1>
<p>
  <a href="library.html"><img src="images/library.png" width="180" height="100"
     alt="About the library"></a>
  <a href="laboratory.html"><img src="images/laboratory.png" width="180" height="100"
     alt="About the laboratory"></a>
  <a href="ground.html"><img src="images/ground.png" width="180" height="100"
     alt="About the ground"></a>
</p>
```

**Browser View**

![Three small drawings side by side: library, laboratory and ground](figures/s04.png)

**Explanation.** The `img` is the content of the `a` element, so the whole image is the link. Its alternative text says where the link leads. The sizes are half of the real ones, so the proportion is kept.

### Program 3.5 A Syllabus as a Nested List

**Problem.** Show a syllabus with units (numbered in Roman numerals), topics (numbered) and practicals (with bullets).

```html
<h1>Web Technologies</h1>
<ol type="I">
  <li>HTML
    <ol>
      <li>Text and lists</li>
      <li>Links and images
        <ul>
          <li>Practical: department page</li>
          <li>Practical: image map</li>
        </ul>
      </li>
    </ol>
  </li>
  <li>CSS
    <ol>
      <li>Selectors</li>
      <li>Layout</li>
    </ol>
  </li>
</ol>
```

**Browser View**

![Two units I and II, with topics numbered 1 and 2, and practicals under the second topic of Unit I](figures/s05.png)

**Explanation.** Each inner list is written before the `</li>` of its item. The kind of number is a part of the content here, because people speak of "Unit II", so `type` is right.
