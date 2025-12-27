const stateSelect = document.getElementById('state-select');
const inputDateInit = document.getElementById('date-init-input');
const inputDateEnd = document.getElementById('date-end-input');


function disableInput()
{
    if(stateSelect.value != 'acogida')
    {
        inputDateInit.disabled = true;
        inputDateEnd.disabled = true;
        inputDateEnd.value = '';
        inputDateInit.value = '';
    }
    else
    {
        inputDateInit.disabled = false;
        inputDateEnd.disabled = false;
    }
}



document.addEventListener('DOMContentLoaded', () => {
    disableInput();
});


stateSelect.addEventListener('change', () => {
    disableInput();

});
