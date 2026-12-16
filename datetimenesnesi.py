import datetime
bugun=datetime.date.today()
yil=int(input("doğum yılınızı giriniz"))
ay=int(input("doğum ayınızı giriniz"))
gun=int(input("doğum gununuzu giriniz"))
dogum=datetime.date(year=yil,month=ay,day=gun)
yasanan=bugun-dogum
print("yaşadığınız gün sayısı:",yasanan)