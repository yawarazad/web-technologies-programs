const list = document.querySelector('#events');
const message = document.querySelector('#message');
const retry = document.querySelector('#retry');

function makeCard(event) {
  const card = document.createElement('article');
  const title = document.createElement('h3');
  const text = document.createElement('p');
  const time = document.createElement('time');
  title.textContent = event.title;
  time.dateTime = event.startsAt;
  time.textContent = dateText(event);
  text.append(time, `, ${event.venue}. ${seatsText(event)}`);
  card.append(title, text);
  return card;
}

async function loadEvents() {
  retry.hidden = true;
  list.replaceChildren();
  message.textContent = 'Loading the events ...';
  try {
    const response = await fetch('events.json', { signal: AbortSignal.timeout(10000) });
    if (!response.ok) throw new Error(`Status ${response.status}`);
    const events = await response.json();
    events.sort((a, b) => new Date(a.startsAt) - new Date(b.startsAt));
    list.append(...events.map(makeCard));
    message.textContent = events.length === 0 ? 'No events are planned.' : '';
  } catch (error) {
    console.error(error);
    message.textContent = 'The events could not be loaded.';
    retry.hidden = false;
  }
}

retry.addEventListener('click', loadEvents);
loadEvents();
