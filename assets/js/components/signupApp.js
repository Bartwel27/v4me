// sign in main component
function LoginApp(){
    return(
        <ScrollComp/>
    );
}
const maincont = document.querySelector(".device")
const loginRoot = ReactDOM.createRoot(maincont)
const loginapp = (<LoginApp/>)
loginRoot.render(loginapp)