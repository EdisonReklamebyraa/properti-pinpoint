import PinpointFieldtype from './components/PinpointFieldtype.vue';

Statamic.booting(() => {
    Statamic.$components.register('pinpoint-fieldtype', PinpointFieldtype);
});
