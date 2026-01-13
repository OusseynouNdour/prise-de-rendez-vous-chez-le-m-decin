function addReview() {
    const username = document.getElementById('username').value;
    const rating = document.getElementById('rating').value;
    const comment = document.getElementById('comment').value;

    if (username && rating && comment) {
        const reviewList = document.getElementById('reviewsList');

        const li = document.createElement('li');
        li.classList.add('review');

        const ratingSpan = document.createElement('span');
        ratingSpan.classList.add('rating');
        ratingSpan.textContent = `Évaluation: ${rating}/5`;

        const usernamePara = document.createElement('p');
        usernamePara.textContent = `Par: ${username}`;

        const commentPara = document.createElement('p');
        commentPara.textContent = comment;

        li.appendChild(ratingSpan);
        li.appendChild(usernamePara);
        li.appendChild(commentPara);

        reviewList.appendChild(li);

        // Réinitialiser le formulaire
        document.getElementById('reviewForm').reset();
    } else {
        alert("Veuillez remplir tous les champs du formulaire.");
    }
}
