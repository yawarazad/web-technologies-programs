function show(place, names) {
  place.innerHTML = names.map((name) => `<li>${name}</li>`).join('');
}
