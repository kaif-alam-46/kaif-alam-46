const temperatureField = document.querySelector(".temp p");
const locationParas = document.querySelectorAll(".location p");
const locationfield = locationParas[0];
const datefield = locationParas[1];
const conditionField = document.querySelector(".condition p:last-child");
const searchField = document.querySelector(".search_area");
const form = document.querySelector("form");

form.addEventListener("submit", searchForLocation);

let targetLocation = "Lucknow";


function showCurrentDateTime(localtime) {

  const dateObj = new Date(localtime);

  const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
  const dayName = days[dateObj.getDay()];

  const date = dateObj.toISOString().split("T")[0]; 
  const time = dateObj.toTimeString().split(" ")[0]; 

  datefield.innerText = `${time} - ${dayName}, ${date}`;
}

const fetchresult = async (targetLocation) => {
  let url = `https://api.weatherapi.com/v1/current.json?key=6e81a1f3380b4cb79cc200258252810&q=${targetLocation}&aqi=no`;

  const res = await fetch(url);
  const data = await res.json();

  console.log(data);

  let locationName = data.location.name;
  let localtime = data.location.localtime;
  let temp = data.current.temp_c;
  let condition = data.current.condition.text;

  updateDetails(temp, locationName, localtime, condition);
};


function updateDetails(temp, locationName, localtime, condition) {
  temperatureField.innerText = temp + "°C";
  locationfield.innerText = locationName;
  conditionField.innerText = condition;
  showCurrentDateTime(localtime);
}

function searchForLocation(e) {
  e.preventDefault();
  let target = searchField.value.trim();
  if (target === "") return;
  fetchresult(target);
}

setInterval(() => {
  const currentText = datefield.innerText;
  if (currentText.includes("-")) {
    const parts = currentText.split(" - ")[1];
    const currentTime = new Date();
    const time = currentTime.toTimeString().split(" ")[0];
    datefield.innerText = `${time} - ${parts}`;
  }
}, 1000);

fetchresult(targetLocation);
