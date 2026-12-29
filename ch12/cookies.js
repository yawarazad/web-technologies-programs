function setCookie(name, value, days) {
  const age = days * 24 * 60 * 60;
  document.cookie = `${name}=${encodeURIComponent(value)}; max-age=${age}; path=/; SameSite=Lax`;
}

function getCookie(name) {
  for (const pair of document.cookie.split('; ')) {
    const [key, value] = pair.split('=');
    if (key === name) return decodeURIComponent(value);
  }
  return null;
}

function deleteCookie(name) {
  setCookie(name, '', 0);
}
