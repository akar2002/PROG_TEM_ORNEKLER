while True:
    sifre=input("şifre giriniz")
    if len(sifre)>6 or len(sifre)<6:
        continue
    else:
        print(sifre,"şifreniz belirlendi")
        break