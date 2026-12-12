const address = document.getElementById('address_id');
const newAddress = document.getElementById('new-address');

function updateAddressForm() {
    const isNew = address.value === '0';
    newAddress.hidden = !isNew;
    for (const field of newAddress.querySelectorAll('input')) {
        field.disabled = !isNew;
        field.required = isNew;
    }
}

address.addEventListener('change', updateAddressForm);
updateAddressForm();
