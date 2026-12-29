const day = 'Sunday';

switch (day) {
  case 'Saturday':
  case 'Sunday':
    console.log('Holiday');
    break;
  case 'Friday':
    console.log('Half day');
    break;
  default:
    console.log('Working day');
}
