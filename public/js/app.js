function showTab(tab) {
    const heroesGrid = document.getElementById('heroesGrid');
    const villainsGrid = document.getElementById('villainsGrid');
    const buttons = document.querySelectorAll('.tab-btn');

    buttons.forEach(btn => btn.classList.remove('active'));
    
    if (tab === 'heroes') {
        heroesGrid.classList.remove('hidden');
        villainsGrid.classList.add('hidden');
        buttons[0].classList.add('active');
    } else {
        heroesGrid.classList.add('hidden');
        villainsGrid.classList.remove('hidden');
        buttons[1].classList.add('active');
    }
}