const { createApp, ref, computed } = Vue;

function drawChart(events) {
  const totals = new Map();
  for (const e of events) {
    totals.set(e.category, (totals.get(e.category) ?? 0) + e.registered);
  }
  const canvas = document.querySelector('#chart');
  const text = [...totals].map(([category, n]) => `${category} ${n}`).join(', ');
  canvas.setAttribute('aria-label', 'Registrations: ' + text);
  Chart.getChart(canvas)?.destroy();
  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: [...totals.keys()],
      datasets: [{ label: 'Registrations', data: [...totals.values()],
        backgroundColor: '#1f3a5f' }],
    },
    options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
  });
}

createApp({
  setup() {
    const events = ref([]);
    const state = ref('loading');
    const word = ref('');
    const category = ref('');
    const onlyOpen = ref(false);

    const categories = computed(() => [...new Set(events.value.map((e) => e.category))]);
    const shown = computed(() => events.value.filter((e) =>
      e.title.toLowerCase().includes(word.value.trim().toLowerCase())
      && (category.value === '' || e.category === category.value)
      && (!onlyOpen.value || e.status === 'open')));

    async function load() {
      state.value = 'loading';
      try {
        const response = await fetch('events.json');
        if (!response.ok) throw new Error(`Status ${response.status}`);
        const data = await response.json();
        data.sort((a, b) => new Date(a.startsAt) - new Date(b.startsAt));
        events.value = data;
        state.value = 'ready';
        drawChart(data);
      } catch (error) {
        console.error(error);
        state.value = 'error';
      }
    }
    load();

    return { state, word, category, onlyOpen, categories, shown, load, dateText, seatsText };
  },
}).mount('#app');
