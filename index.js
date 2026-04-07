

const API_film = "https://api.themoviedb.org/3/movie/popular?api_key=deef703968a55552619bce317a68ddfe&language=fr-FR";

 async function ImageFilm() {

 try{

const api = await fetch( API_film );

if(!api.ok){
    throw new Error("il y a un probleme avec l' api");  
}

const Data = await api.json();
const Film = await Data.results;

const hero = document.getElementById("scene-film");

  hero.style.backgroundImage = `url(https://image.tmdb.org/t/p/original${Film[0].backdrop_path})`;
hero.style.backgroundSize = "cover";
    hero.style.backgroundPosition = "top center";

Film.forEach( Film => {

const imageFilm = document.createElement("img");
 imageFilm.src = `https://image.tmdb.org/t/p/w500${Film.poster_path}`;
imageFilm.alt = Film.title;
document.getElementById("galerie").appendChild(imageFilm);
});

}catch(error){
    console.error(error) ;
}

}
if (document.getElementById("galerie")) {
    ImageFilm();
}


// ----- je vais faire un mode sombre et un mode jour juste pour le design de mon site ct pas obliger mais je veux m ameliorer dans le design de mon site   ----

const theme = document.getElementById('theme');

function NuitJour() {
  const themeactuel = document.documentElement.getAttribute('mode-theme');
  if (themeactuel === 'nuit') {
    document.documentElement.setAttribute('mode-theme', 'jour');
    localStorage.setItem('theme', 'jour');
  } else {
    document.documentElement.setAttribute('mode-theme', 'nuit');
    localStorage.setItem('theme', 'nuit');
  }
}

const enregistrement = localStorage.getItem('theme');

if (enregistrement === 'nuit') {
  document.documentElement.setAttribute('mode-theme', 'nuit');
  if (theme) theme.checked = true;
} else {
  document.documentElement.setAttribute('mode-theme', 'jour');
  if (theme) theme.checked = false;
}

if (theme) theme.addEventListener('change', NuitJour);


// --------- pareil pour le design je vais faire une sorte de coullissement automatique de mes film  dans le class="autre-film" id ="galerie" , le but c de rendre le site plus attractif et ca m entraine  .


let compteur = 0;

function coullissement(){
    const glissement = document.getElementById("galerie");
    compteur += 1;
    glissement.scrollLeft = compteur;

    if(compteur >= glissement.scrollWidth - glissement.clientWidth){
        compteur = 0;
    }
}

if (document.getElementById("galerie")) {
    setInterval(coullissement, 30);
}

// -----je fais un scroll pour le hero section des page film drama et action 


let compteur2 = 0;

function coullissement2(){
    const glissement2 = document.getElementById("galerie_film");
    compteur2 += 1;
    glissement2.scrollLeft = compteur2;

    if(compteur2 >= glissement2.scrollWidth - glissement2.clientWidth){
        compteur2 = 0;
    }
}

if (document.getElementById("galerie_film")) {
    setInterval(coullissement2, 20);
}