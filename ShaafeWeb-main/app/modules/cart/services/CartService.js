(function() {
    'use strict';

    function CartService() {
        /*
         * Cart fields
         */
        this.cartForm = {
            'name': '',
            'email': '',
            'reason_of_visit': '',
            'questionnaire': '',
            'add_note': '',
            'payment_at_booking': '',
            'clinics': [],
            'doctors': [],
        };
        
        this.cartBookingForm = {
            'reason_of_visit': '',
            'questionnaire': '',
            'add_note': '',
            'payment_at_booking': '',
        };
        
        
      

    }

    angular.module('careclixApp.Cart').service('CartService', [CartService]);
})();

