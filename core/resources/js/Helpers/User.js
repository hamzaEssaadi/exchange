import Token from './Token'
import {store} from "../store";
class User {


    hasToken() {
        const storedToken =store.getters.access_token;
        if (storedToken) {
            return Token.isValid(storedToken);
        }
        return false;
    }
    loggedIn() {
        return this.hasToken();
    }
}
export default User=new User();