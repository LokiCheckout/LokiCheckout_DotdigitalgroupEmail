define(['Magento_Customer/js/customer-data'], function (customerData) {
    'use strict';

    return function () {
        customerData.getInitCustomerData().done(function () {
            if (!customerData.get('cart')().data_id) {
                customerData.reload(['cart'], false);
            }
        });
    };
});
