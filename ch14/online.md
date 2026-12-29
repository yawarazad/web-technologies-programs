# JavaScript Libraries and Frameworks: Online Programs

These programs continue Section 14.12.

### Program 14.5 Marks Calculator in Vue

**Problem.** Enter the marks in several subjects. Display the total, the percentage and the grade while the user types. Subjects can be added and removed.

```html
<h1>Marks Calculator</h1>
<div id="app">
  <p v-for="(s, i) in subjects" :key="s.id">
    <label>Subject {{ i + 1 }}:
      <input type="number" min="0" max="100" v-model.number="s.marks"></label>
    <button type="button" :disabled="subjects.length === 1" @click="subjects.splice(i, 1)">
      Remove</button>
    <strong v-if="wrong(s)"> Enter 0 to 100</strong>
  </p>
  <button type="button" @click="add">Add a subject</button>
  <p v-if="ready">Total: {{ total }} of {{ subjects.length * 100 }},
    {{ percent.toFixed(1) }} %, grade {{ grade }}</p>
</div>

<script>
  const { createApp, ref, computed } = Vue;

  createApp({
    setup() {
      let last = 1;
      const subjects = ref([{ id: 1, marks: '' }]);
      const add = () => subjects.value.push({ id: ++last, marks: '' });
      const wrong = (s) => typeof s.marks !== 'number' || s.marks < 0 || s.marks > 100;
      const ready = computed(() => !subjects.value.some(wrong));
      const total = computed(() => subjects.value.reduce((sum, s) => sum + s.marks, 0));
      const percent = computed(() => total.value / subjects.value.length);
      const grade = computed(() => {
        if (percent.value >= 80) return 'A';
        if (percent.value >= 60) return 'B';
        return percent.value >= 40 ? 'C' : 'F';
      });
      return { subjects, add, wrong, ready, total, percent, grade };
    },
  }).mount('#app');
</script>
```

**Browser View** (with one wrong entry corrected)

![Three subjects with marks 78, 65 and 91, and the line Total: 234 of 300, 78.0 %, grade B](figures/s05.png)

**Explanation.** `v-model.number` converts the text of a box to a number. An empty box gives an empty string, so `wrong` checks the type first. The result is displayed only if every entry is a number from 0 to 100. The buttons for removal are disabled when one subject is left.

### Program 14.6 Tabs with jQuery

**Problem.** Display one of three texts by means of tabs that can also be used with the arrow keys.

```html
<h1>Web Technologies</h1>
<div role="tablist" aria-label="Course">
  <button type="button" role="tab" id="t1" aria-controls="p1" aria-selected="true">Syllabus</button>
  <button type="button" role="tab" id="t2" aria-controls="p2" aria-selected="false">Books</button>
  <button type="button" role="tab" id="t3" aria-controls="p3" aria-selected="false">Marks</button>
</div>
<div role="tabpanel" id="p1" aria-labelledby="t1"><p>HTML, CSS, JavaScript and PHP.</p></div>
<div role="tabpanel" id="p2" aria-labelledby="t2"><p>One textbook and the online manuals.</p></div>
<div role="tabpanel" id="p3" aria-labelledby="t3"><p>Theory 70, laboratory 30.</p></div>

<script>
  const $tabs = $('[role="tab"]');

  function select($tab) {
    $tabs.attr({ 'aria-selected': 'false', tabindex: -1 });
    $tab.attr({ 'aria-selected': 'true', tabindex: 0 });
    $('[role="tabpanel"]').hide();
    $('#' + $tab.attr('aria-controls')).show();
  }

  $tabs.on('click', function () { select($(this)); });
  $tabs.on('keydown', function (event) {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
    if (!step) return;
    const next = ($tabs.index(this) + step + $tabs.length) % $tabs.length;
    select($tabs.eq(next).trigger('focus'));
  });
  select($tabs.first());
</script>
```

**Browser View** (second tab)

![Three tabs Syllabus, Books and Marks; the second is selected and its text is shown](figures/s06.png)

**Explanation.** The attributes `role="tab"`, `aria-selected` and `aria-controls` explain the structure to a screen reader. Only the selected tab is reached with the Tab key. The arrow keys move between the tabs. The remainder operator leads from the last tab to the first.
