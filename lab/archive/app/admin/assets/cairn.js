const signOut = document.querySelector('#sign-out');
if (signOut) {
  signOut.hidden = false;
  signOut.addEventListener('click', () => {
    document.cookie = 'cairn_session=; Path=/; Max-Age=0';
    location.assign('/');
  });
}
