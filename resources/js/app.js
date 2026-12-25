import './bootstrap';
import { initBusyForms } from './busy';
import { initBuyBar } from './buy-bar';
import { initConfirmForms } from './confirm';
import { initPickers } from './picker';

initPickers();
initConfirmForms(); // before the busy state, which skips a form that was called off
initBusyForms();
initBuyBar();
