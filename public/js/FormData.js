export default class SummaryFields{
    #label;
    #id;
	#validate;
	#errorMessage;
	
    constructor(id, label, validate, errorMessage){
        this.setLabel(label);
        this.setId(id);
        this.setValidate(validate);
        this.setErrorMessage(errorMessage);
    }
    setLabel(label){
        this.#label = label;
    }
	setValidate(validate){
		this.#validate = validate;
	}
	setErrorMessage(errorMessage){
		this.#errorMessage = errorMessage;
	}
	setId(id){
        this.#id = id;
    }
    getLabel(){
        return this.#label;
    }
    getId(){
        return this.#id;
    }
	getValidate(){
		return this.#validate;
	}
	getErrorMessage(){
		return this.#errorMessage;
	}
	
}