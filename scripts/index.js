let del;

function verwijder() {

    console.log("hoi")

if (confirm("weet je zeker dat je dit wilt verwijderen kerel?")) {
    del = true
    return del;
}
else {
    del = false
    return del;
}


}


  



function filter() {

const form = document.getElementById("formulier");
        const formdata = new FormData(form);


        fetch("./data/data.php", {
            method: 'POST',
            body: formdata,
            
        })
        .then(response => response.text())
        .then(htmlContent => {
            document.getElementById("resultaat").innerHTML = htmlContent;
        })
        .catch(error => {console.log(error)
            
        });

    console.log("hoi");
}