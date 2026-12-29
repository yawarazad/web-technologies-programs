async function loadJSON(url) {
  let response;
  try {
    response = await fetch(url, { signal: AbortSignal.timeout(5000) });
  } catch (error) {
    throw new Error(error.name === 'TimeoutError' ? 'The server did not reply in time'
      : 'The server cannot be reached');
  }
  if (!response.ok) throw new Error(`The server replied with status ${response.status}`);
  try {
    return await response.json();
  } catch (error) {
    throw new Error(error.name === 'TimeoutError' ? 'The server did not reply in time'
      : 'The reply is not JSON');
  }
}
